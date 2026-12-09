<?php
define('ABSPATH', __DIR__);
function sanitize_key($v) { return preg_replace('/[^a-z0-9_\-]/', '', strtolower($v)); }
function remove_accents($v) { return strtr($v, array('é'=>'e','è'=>'e','à'=>'a')); }
function wp_strip_all_tags($v) { return strip_tags($v); }
function esc_attr($v) { return htmlspecialchars($v, ENT_QUOTES); }
function esc_html($v) { return htmlspecialchars($v, ENT_QUOTES); }
function esc_url($v) { return $v; }
class Parcs_HT_Schedule {
    public static function translation($v, $lang, $fallback = '') { return $v[$lang] ?? ($v['fr'] ?? $fallback); }
}
require dirname(__DIR__) . '/includes/class-parcs-ht-tariff-display.php';
require dirname(__DIR__) . '/includes/class-parcs-ht-tariff-public-fixes.php';
function invoke_private($class, $method, $args) {
    $m = new ReflectionMethod($class, $method); $m->setAccessible(true); return $m->invokeArgs(null, $args);
}
function verify($condition, $message) { if (!$condition) throw new RuntimeException($message); }
$adult = array('enabled'=>'1','label'=>array('fr'=>'Adulte'),'cells'=>array('web'=>array('value'=>'12 €')));
foreach (array('Moins de 5 ans','Under 5 years','Unter 5 Jahren') as $age) {
    foreach (array('Gratuit','Free','Kostenlos','0 €') as $free) {
        foreach (array('web','desk','both','legacy') as $source) {
            $child = array('enabled'=>'1','label'=>array('fr'=>'Enfant'),'subtitle'=>array('fr'=>$age),'cells'=>array());
            if ($source === 'legacy') $child['price'] = $free;
            else {
                $child['cells'][$source === 'desk' ? 'desk' : 'web'] = array('value'=>$free,'url'=>'https://tickets.example');
                if ($source === 'both') $child['cells']['desk'] = array('value'=>$free);
            }
            $data = array('individual'=>array($adult,$child),'columns'=>array('individual'=>array(
                array('id'=>'web','label'=>array('fr'=>'En ligne'),'visible'=>'1'),
                array('id'=>'desk','label'=>array('fr'=>'Sur place'),'visible'=>'1')
            )));
            $before = $data;
            $normal = invoke_private('Parcs_HT_Tariff_Display','normalize_for_display',array($data));
            $fixed = invoke_private('Parcs_HT_Tariff_Public_Fixes','fix_tariff_data',array($normal));
            verify($data === $before, 'Source modified');
            verify($fixed['individual'][0] === $normal['individual'][0], 'Adult changed');
            verify($fixed['individual'][1]['cells']['online']['value'] === '', 'Online free remains');
            $html = invoke_private('Parcs_HT_Tariff_Display','price_table',array($fixed,'individual','fr',array('tickets_url'=>'https://tickets.example')));
            preg_match_all('/<article.*?<\/article>/s', $html, $matches);
            $child_html = $matches[0][1];
            verify(substr_count($child_html, '<b>') === 1, 'Duplicate free value');
            verify(strpos($child_html, 'is-onsite') !== false && strpos($child_html, 'is-single') !== false, 'Missing single onsite style');
            verify(strpos($child_html, '>Sur place</span>') !== false, 'Missing channel');
            verify(strpos($child_html, '<a ') === false, 'Child has purchase link');
            verify(strpos($html, 'En ligne') !== false && strpos($html, '12 €') !== false, 'Adult missing');
        }
    }
}
foreach (array(array('Moins de 5 ans','6 €'),array('Moins de 15 ans','Gratuit'),array('De 5 à 14 ans','Gratuit')) as $case) {
    $row = array('subtitle'=>array('fr'=>$case[0]),'cells'=>array('online'=>array('value'=>$case[1])));
    $data = array('individual'=>array($row));
    $fixed = invoke_private('Parcs_HT_Tariff_Public_Fixes','fix_tariff_data',array($data));
    verify($fixed['individual'][0] === $row, 'Unrelated row changed');
}
echo "Under-five onsite rendering: 48 scenarios and 3 exclusions passed.\n";


// Keep tariff channel context in the text and accessible names without changing the existing grid.
function tariff_plain_text($html) {
    return trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($html), ENT_QUOTES, 'UTF-8')));
}
$channels = array(
    array('id'=>'onsite','label'=>array('fr'=>'Sur place','en'=>'On site','de'=>'Vor Ort')),
    array('id'=>'online','label'=>array('fr'=>'En ligne','en'=>'Online','de'=>'Online'))
);
foreach (array('fr','en','de') as $lang) {
    $onsite = $channels[0]['label'][$lang];
    $online = $channels[1]['label'][$lang];
    $adult = array('enabled'=>'1','label'=>array('fr'=>'Adulte','en'=>'Adult','de'=>'Erwachsen'),'cells'=>array('onsite'=>array('value'=>'12,50 €'),'online'=>array('value'=>'12 €')));
    $child = array('enabled'=>'1','label'=>array('fr'=>'Moins de 5 ans','en'=>'Under 5','de'=>'Unter 5'),'cells'=>array('onsite'=>array('value'=>'0 €'),'online'=>array('value'=>'')));
    $data = array('columns'=>array('individual'=>$channels),'individual'=>array($adult,$child));
    $before = $data;
    $html = invoke_private('Parcs_HT_Tariff_Display','price_table',array($data,'individual',$lang,array('tickets_url'=>'https://tickets.example')));
    preg_match_all('/<article.*?<\/article>/s', $html, $matches);
    verify(count($matches[0]) === 2, 'Expected two tariff rows');
    $adult_html = $matches[0][0]; $child_html = $matches[0][1];
    verify(strpos(tariff_plain_text($adult_html), $onsite . ': 12,50 € ' . $online . ': 12 €') !== false, 'Channel/price association lost: ' . $lang);
    verify(substr_count($adult_html,'parcs-ht-tariff-ui__sr-label') === 2, 'Missing accessible labels: ' . $lang);
    verify(strpos($adult_html,'href="https://tickets.example"') !== false && substr_count($adult_html,'<a ') === 1, 'Ticket URL changed');
    verify(substr_count($child_html,'<b>') === 1 && strpos($child_html,'is-single') !== false && strpos($child_html,'<a ') === false, 'Blank online cell must remain blank');
    verify(strpos($child_html,'>' . $onsite . '</span>') !== false, 'Single cell visible label changed');
    verify($data === $before, 'Tariff data mutated');

    $cell = array('id'=>'onsite','label'=>$onsite,'value'=>'8 €','old'=>'10 €','online'=>false,'url'=>'','special'=>true);
    $promo = invoke_private('Parcs_HT_Tariff_Display','render_cell',array($cell,$lang,false));
    $old_label = array('fr'=>'Ancien tarif','en'=>'Previous price','de'=>'Alter Preis')[$lang];
    $new_label = array('fr'=>'Tarif actuel','en'=>'Current price','de'=>'Aktueller Preis')[$lang];
    verify(strpos(tariff_plain_text($promo), $onsite . ': ' . $old_label . ': 10 € ' . $new_label . ': 8 €') !== false, 'Previous/current price context missing');
    verify(strpos($promo,'<del>') !== false && strpos($promo,'<b>8 €</b>') !== false, 'Promotion layout changed');
    $cell['special'] = false;
    $standard = invoke_private('Parcs_HT_Tariff_Display','render_cell',array($cell,$lang,false));
    verify(strpos($standard,'<del>') === false && strpos($standard,'10 €') === false, 'Old price leaked into standard tariff');
    $cell['label'] = '<test>'; $cell['value'] = '<script>';
    $escaped = invoke_private('Parcs_HT_Tariff_Display','render_cell',array($cell,$lang,false));
    verify(strpos($escaped,'<test>') === false && strpos($escaped,'<script>') === false, 'Escaping regressed');
}
echo "Accessible tariff HTML: FR/EN/DE scenarios passed.\n";
