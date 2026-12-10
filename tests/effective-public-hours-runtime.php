<?php

// Verify the public projection against the canonical day resolver, not
// against a second implementation of rule priorities.
if (!defined('ABSPATH')) define('ABSPATH', __DIR__ . '/');
$root = getenv('PLUGIN_ROOT') ?: dirname(__DIR__);
require_once $root . '/includes/class-parcs-ht-schedule.php';

function effective_assert($condition, $message) {
    if (!$condition) {
        fwrite(STDERR, "[FAIL] $message\n");
        exit(1);
    }
}

function effective_period($start, $end, $open, $close, $weekdays = array(), $extra = array()) {
    return array_replace(array('enabled'=>'1','start'=>$start,'end'=>$end,'open'=>$open,'close'=>$close,'weekdays'=>$weekdays), $extra);
}

function effective_exception($start, $end, $type, $priority, $extra = array()) {
    return array_replace(array('enabled'=>'1','start'=>$start,'end'=>$end,'type'=>$type,'priority'=>$priority), $extra);
}

function effective_slots($row) {
    $slots = array(array('open'=>$row['open'], 'close'=>$row['close']));
    if (!empty($row['open2']) && !empty($row['close2'])) $slots[] = array('open'=>$row['open2'], 'close'=>$row['close2']);
    return $slots;
}

function verify_projection($season) {
    $original = $season;
    $projection = Parcs_HT_Schedule::opening_projection($season);
    effective_assert($season === $original, 'Stored rows must not be changed');
    $first = new DateTimeImmutable($season['season_start']);
    $last = new DateTimeImmutable($season['season_end']);
    foreach (array('regular_periods', 'exceptions') as $type) {
        foreach ($projection[$type] as $row) {
            effective_assert($row['start'] >= $season['season_start'] && $row['end'] <= $season['season_end'], 'Projected ranges must be inside the season');
        }
    }

    for ($day = $first; $day <= $last; $day = $day->modify('+1 day')) {
        $date = $day->format('Y-m-d');
        $regular = array_values(array_filter($projection['regular_periods'], static function ($row) use ($date, $day) {
            return $row['start'] <= $date && $row['end'] >= $date && in_array($day->format('N'), $row['weekdays'], true);
        }));
        $special = array_values(array_filter($projection['exceptions'], static function ($row) use ($date) {
            return $row['start'] <= $date && $row['end'] >= $date;
        }));
        $expected = Parcs_HT_Schedule::resolve_day($season, array(), $date);
        effective_assert(count($regular) + count($special) <= 1, "Overlapping public rules: $date");
        effective_assert(count($special) === (int)$expected['exceptional'], "Exceptional status differs: $date");
        $actual = array();
        if ($regular) $actual = effective_slots($regular[0]);
        if ($special && $special[0]['type'] !== 'closed') $actual = effective_slots($special[0]);
        effective_assert($actual === $expected['slots'], "Public hours differ from the calendar: $date");
        if ($special) effective_assert(($special[0]['context'] ?? array()) === ($expected['exception']['context'] ?? array()), "Public exception context lost: $date");
    }
    return $projection;
}

$season = array(
    'season_start'=>'2027-03-20',
    'season_end'=>'2027-11-14',
    'regular_periods'=>array(
        effective_period('2027-03-01','2027-06-30','09:30','12:00',array(),array('open2'=>'13:00','close2'=>'17:30')),
        effective_period('2027-07-01','2027-08-31','09:30','18:00',array('1','2','3','4','5','6','7')),
        effective_period('2027-09-01','2027-11-30','13:00','17:00',array('1','2','3','4','5')),
        effective_period('2027-09-01','2027-11-30','10:00','17:00',array('6','7')),
        effective_period('2027-09-01','2027-11-30','08:00','21:00',array()), // lower priority by existing order
    ),
    'exceptions'=>array(
        effective_exception('2027-03-27','2027-03-29','hours',20,array('open'=>'09:30','close'=>'17:30')),
        effective_exception('2027-05-01','2027-05-02','hours',20,array('open'=>'09:00','close'=>'12:00','open2'=>'13:00','close2'=>'16:00')),
        effective_exception('2027-05-02','2027-05-02','closed',20,array('context'=>array('fr'=>'Fermeture exceptionnelle'))),
        effective_exception('2027-07-01','2027-07-05','closed',10),
        effective_exception('2027-07-03','2027-07-04','hours',30,array('open'=>'09:00','close'=>'14:00')),
        effective_exception('2027-09-10','2027-09-10','hours',30), // invalid hours: fallback to regular
        effective_exception('2027-11-08','2027-11-10','closed',20),
        effective_exception('2026-10-25','2026-10-25','closed',100),
        effective_exception('2027-11-14','2027-11-20','hours',20,array('open'=>'10:00','close'=>'14:00')),
        effective_exception('2027-08-15','2027-08-15','closed',100,array('enabled'=>'0')),
    ),
);

$projection = verify_projection($season);
effective_assert(strpos(json_encode($projection), '2026-10-25') === false, 'Out-of-season exception is not projected');
effective_assert(strpos(json_encode($projection), '08:00') === false, 'Losing overlapping regular period is not projected');

$season['exceptions'] = array();
$restored = verify_projection($season);
effective_assert($restored['exceptions'] === array(), 'Removing exceptions restores ordinary rules');
$cross_year = array(
    'season_start'=>'2027-12-28',
    'season_end'=>'2028-01-08',
    'regular_periods'=>array(effective_period('2027-12-01','2028-01-31','10:00','17:00',array('1','3','5'))),
    'exceptions'=>array(effective_exception('2027-12-31','2028-01-02','closed',20)),
);
verify_projection($cross_year);
effective_assert(Parcs_HT_Schedule::opening_projection(array()) === array('regular_periods'=>array(),'exceptions'=>array()), 'No invalid unbounded public season');

echo "Effective public opening hours: all dates match the canonical calendar, including split hours, priorities and cross-year boundaries.\n";
