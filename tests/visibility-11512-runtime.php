<?php

define('ABSPATH', __DIR__);
$GLOBALS['options'] = array();
$GLOBALS['admin'] = false;
function get_option($key, $fallback = array()) { return $GLOBALS['options'][$key] ?? $fallback; }
function update_option($key, $value, $autoload = null) { $GLOBALS['options'][$key] = $value; return true; }
function map_deep($value, $callback) { return is_array($value) ? array_map(static function ($v) use ($callback) { return map_deep($v, $callback); }, $value) : $callback($value); }
function is_admin() { return $GLOBALS['admin']; }
function current_user_can($cap) { return true; }
function wp_verify_nonce($value, $action) { return $value === 'valid'; }
function wp_unslash($value) { return $value; }
function sanitize_text_field($value) { return trim((string)$value); }
function sanitize_key($value) { return preg_replace('/[^a-z0-9_-]/', '', strtolower($value)); }
function wp_date($format, $stamp = null, $zone = null) { $date = $GLOBALS['test_today'] ?? '2026-09-15'; return $format === 'Y' ? substr($date, 0, 4) : $date; }
function remove_accents($value) { return strtr((string)$value, array('é'=>'e','è'=>'e','ê'=>'e','à'=>'a','ù'=>'u','ô'=>'o','î'=>'i')); }
function esc_url_raw($value) { return $value; }
function esc_attr($value) { return htmlspecialchars((string)$value, ENT_QUOTES); }
function esc_html($value) { return htmlspecialchars((string)$value, ENT_QUOTES); }
final class Parcs_HT_Defaults {
    const OPTION = 'main';
    public static function is_building_settings() { return false; }
    // Une fixture de données doit refléter la préparation canonique déplacée
    // dans Defaults::all_settings() par l'optimisation PHP.
    public static function all_settings() {
        $settings = get_option(self::OPTION);
        if (!is_array($settings) || is_admin()) return $settings;
        $today = Parcs_HT_Display_Policy::today($settings);
        if (isset($settings['tariffs']) && is_array($settings['tariffs'])) {
            $settings['tariffs'] = Parcs_HT_Display_Policy::normalize_tariffs($settings['tariffs']);
        }
        foreach ((array)($settings['seasons'] ?? array()) as $year => $season) {
            if (!is_array($season)) continue;
            if (isset($season['tariffs']) && is_array($season['tariffs'])) {
                $season['tariffs'] = Parcs_HT_Display_Policy::normalize_tariffs($season['tariffs']);
            }
            $settings['seasons'][$year] = Parcs_HT_Display_Policy::apply_season_visibility($season, $today);
        }
        return $settings;
    }
}
$root = getenv('PLUGIN_ROOT') ?: dirname(__DIR__);
require_once $root . '/includes/class-parcs-ht-display-policy.php';
require_once $root . '/includes/class-parcs-ht-group-tariff-settings.php';
require_once $root . '/includes/class-parcs-ht-public-visibility.php';
require_once $root . '/includes/class-parcs-ht-group-quotes.php';
require_once $root . '/includes/class-parcs-ht-tariff-identities.php';
function check11512($ok, $message) { if (!$ok) { fwrite(STDERR, "FAIL: $message\n"); exit(1); } echo "OK: $message\n"; }
$legacy = array('columns'=>array('individual'=>array(array('id'=>'old_price','label'=>array('fr'=>'Sur place')))), 'individual'=>array(array('enabled'=>'1','cells'=>array('old_price'=>array('value'=>'12 €')))));
$fixed = Parcs_HT_Display_Policy::normalize_tariffs($legacy);
check11512($fixed['individual'][0]['cells']['onsite']['value'] === '12 €', 'legacy 2026 visitor value survives column normalization');
check11512($fixed['columns']['individual'][0]['id'] === 'onsite' && $fixed['columns']['individual'][1]['visible'] === '0', '2026 onsite only: no empty online column');
check11512($fixed === Parcs_HT_Display_Policy::normalize_tariffs($fixed), 'normalization is idempotent');
$legacy['columns']['individual'][] = array('id'=>'web','label'=>array('fr'=>'En ligne'));
$legacy['individual'][0]['cells']['web'] = array('value'=>'11 €','old_value'=>'12 €');
$fixed = Parcs_HT_Display_Policy::normalize_tariffs($legacy);
check11512($fixed['individual'][0]['cells']['online']['value'] === '11 €' && $fixed['columns']['individual'][1]['visible'] === '1', 'two real channels: onsite first, online second');
$fixed['individual'][0]['cells']['online']['value'] = '';
check11512(Parcs_HT_Display_Policy::normalize_tariffs($fixed)['individual'][0]['cells']['online']['value'] === '', 'intentional empty value is not resurrected from legacy cells');
$rows = array(
 array('id'=>'tariff_row_000001','enabled'=>'1','label'=>array('fr'=>'Scolaire / extrascolaire'),'cells'=>array('tariff_col_000001'=>array('value'=>'6,50 €'))),
 array('id'=>'tariff_row_000002','enabled'=>'1','label'=>array('fr'=>'Adulte'),'cells'=>array('tariff_col_000001'=>array('value'=>'9 €'))),
 array('id'=>'tariff_row_000003','enabled'=>'1','label'=>array('fr'=>'Personne en situation de handicap et accompagnateur'),'cells'=>array('tariff_col_000001'=>array('value'=>'6,50 €'))),
);
$season = array('published'=>'0','tariffs'=>array('groups'=>$rows,'columns'=>array('groups'=>array(array('id'=>'tariff_col_000001')))));
$GLOBALS['options'][Parcs_HT_Group_Tariff_Settings::OPTION] = array('version'=>4,'seasons'=>array('2027'=>array('published'=>'0','display_from'=>'2099-01-01')));
$GLOBALS['options'][Parcs_HT_Group_Quotes::OPTION] = array('tariff_bindings'=>array('2027'=>array('column_id'=>'tariff_col_000001','child_row_id'=>'tariff_row_000001','adult_row_id'=>'tariff_row_000002','disability_row_id'=>'tariff_row_000003','companion_row_id'=>'tariff_row_000003')));
foreach (range(0,15) as $mask) {
 $v=$season;
 foreach (array('calendar_visible','retail_tariffs_visible','group_quotes_enabled','group_tariffs_visible') as $i=>$key) $v[$key]=($mask & (1 << $i)) ? '1' : '0';
 $GLOBALS['options']['main']=array('seasons'=>array('2027'=>$v));
 // Le nouveau moteur devis possède son propre état annuel ; le test le synchronise comme le ferait une sauvegarde admin réelle.
 $GLOBALS['options'][Parcs_HT_Group_Quotes::STATE_OPTION]=array('version'=>Parcs_HT_Group_Quotes::STATE_VERSION,'years'=>array('2027'=>array('enabled'=>($mask&4)?'1':'0')));
 $filtered=Parcs_HT_Display_Policy::filter_main_option($GLOBALS['options']['main']);
 check11512(($filtered['seasons']['2027']['published']==='1') === (bool)($mask&1), "calendar independent mask $mask");
 check11512(in_array('2027',Parcs_HT_Display_Policy::retail_years(),true) === (bool)($mask&2), "retail independent mask $mask");
 check11512(Parcs_HT_Group_Tariff_Settings::quote_enabled('2027') === (bool)($mask&4), "quote control independent mask $mask");
 check11512(in_array('2027',Parcs_HT_Group_Tariff_Settings::public_years(),true) === (bool)($mask&8), "group site independent mask $mask");
 $quote=Parcs_HT_Group_Quotes::settings(true);
 check11512(((string)($quote['seasons']['2027']['published']??'0')==='1') === (bool)($mask&4), "real quote engine permission mask $mask");
 if($mask&4) check11512((string)$quote['seasons']['2027']['adult']==='9', 'quote reads 2027 canonical adult price');
}
// Régression #95 : les sélecteurs historiques doivent respecter la même fenêtre de visibilité.
$season2026 = array(
 'published'=>'1','calendar_visible'=>'0','retail_tariffs_visible'=>'0','groups_schedule_visible'=>'0','group_tariffs_visible'=>'0','group_quotes_enabled'=>'0',
 'public_display_from'=>'2026-01-01','public_display_until'=>'2026-10-30',
 'tariffs'=>array('groups'=>array(array('enabled'=>'1','price'=>'9 €'))),
);
$season2027 = array(
 'published'=>'0','calendar_visible'=>'0','retail_tariffs_visible'=>'0','groups_schedule_visible'=>'0','group_tariffs_visible'=>'0','group_quotes_enabled'=>'0',
 'public_display_from'=>'2026-10-30','public_display_until'=>'',
 'tariffs'=>array('groups'=>array(array('enabled'=>'1','price'=>'9,50 €'))),
);
$GLOBALS['options']['main'] = array('timezone'=>'Europe/Paris','seasons'=>array('2026'=>$season2026,'2027'=>$season2027));
Parcs_HT_Display_Policy::filter_main_option($GLOBALS['options']['main']);
$GLOBALS['options'][Parcs_HT_Group_Tariff_Settings::OPTION] = array('version'=>4,'seasons'=>array(
 '2026'=>array('published'=>'1','display_from'=>'2026-01-01'),
 '2027'=>array('published'=>'1','display_from'=>'2026-10-30'),
));
foreach (array('2026-10-29'=>array('2026'),'2026-10-30'=>array('2027'),'2026-10-31'=>array('2027')) as $date=>$expected) {
 $GLOBALS['test_today']=$date;
 check11512(Parcs_HT_Display_Policy::retail_years()===$expected, "retail tariffs follow central visibility on $date");
 check11512(Parcs_HT_Group_Tariff_Settings::public_years()===$expected, "group tariffs follow central visibility on $date");
 check11512(Parcs_HT_Group_Tariff_Settings::public_year()===$expected[0], "group tariff shortcode selects the centrally visible season on $date");
 check11512(Parcs_HT_Display_Policy::group_schedule_years()===$expected, "group schedules follow central visibility on $date");
 check11512(Parcs_HT_Public_Visibility::calendar_years()===$expected, "calendar follows central visibility on $date");
 check11512(Parcs_HT_Public_Visibility::quote_years()===$expected, "quote visibility follows central visibility on $date");
 $state = Parcs_HT_Public_Visibility::filter_quote_state(array('years'=>array(
     '2026'=>array('enabled'=>'1'), '2027'=>array('enabled'=>'1'), '2099'=>array('enabled'=>'1')
 )));
 check11512(!isset($state['years']['2099']), 'orphaned legacy quote year not exposed');
 foreach (array('2026','2027') as $year) {
     check11512(($state['years'][$year]['enabled']==='1')===in_array($year,$expected,true), "quote state matches public year $year on $date");
 }
}
unset($GLOBALS['test_today']);

$GLOBALS['admin']=true;
$old=array('seasons'=>array('2026'=>array('published'=>'1','retail_tariffs_visible'=>'1'),'2027'=>$v));
$_POST=array('action'=>'parcs_ht_save','_wpnonce'=>'valid','season_year'=>'2027','settings'=>array('general'=>array('group_quotes_enabled'=>'0')));
$saved=Parcs_HT_Display_Policy::save_controls($old,$old,'main');
check11512($saved['seasons']['2026']===$old['seasons']['2026'], 'saving 2027 does not change 2026');
check11512($saved['seasons']['2027']['retail_tariffs_visible']==='1', 'partial save preserves absent controls');
check11512($saved['seasons']['2027']['group_quotes_enabled']==='0', 'explicit OFF is persisted');
$_POST['_wpnonce']='invalid';
check11512(Parcs_HT_Display_Policy::save_controls($old,$old,'main')===$old,'invalid nonce never writes');
echo "Visibility and prices runtime OK\n";

function wp_enqueue_script($name) {}
function sanitize_email($value) { return $value; }
function esc_url($value) { return $value; }
function wp_kses_post($value) { return $value; }
function wp_kses($value, $allowed) { return $value; }
require_once $root . '/includes/class-parcs-ht-schedule.php';
require_once $root . '/includes/class-parcs-ht-public-seasons.php';
require_once $root . '/includes/class-parcs-ht-shortcodes.php';
$GLOBALS['admin']=false;
$visitor = $legacy;
$visitor['individual'][0]['label']=array('fr'=>'Adulte');
unset($visitor['individual'][0]['cells']['web']);
$visitor['groups']=array(); $visitor['notes']=array();
$visitor['print']=array('pdf_enabled'=>'0');
$a=array('published'=>'1','retail_tariffs_visible'=>'1','group_tariffs_visible'=>'0','tariffs'=>$visitor);
$b=$a;$b['published']='0';$b['tariffs']['individual'][0]['cells']['web']=array('value'=>'11 €');
$GLOBALS['options']['main']=array('seasons'=>array('2026'=>$a,'2027'=>$b));
Parcs_HT_Display_Policy::filter_main_option($GLOBALS['options']['main']);
$method=new ReflectionMethod('Parcs_HT_Shortcodes','tariffs'); $method->setAccessible(true);
$html=$method->invoke(null,'test','fr','',array('general'=>array()));
check11512(strpos($html,'data-htp-year-panel="2026"')!==false && strpos($html,'data-htp-year-panel="2027"')!==false,'real renderer includes authorized years');
preg_match('/data-htp-year-panel="2026".*?(?=data-htp-year-panel="2027")/s',$html,$match);
check11512(strpos($match[0],'12 €')!==false && strpos($match[0],'data-htp-channel="online"')===false,'real 2026 HTML has onsite price and no online cell');
check11512(strpos($html,'data-htp-channel="onsite"')<strpos($html,'data-htp-channel="online"'),'real HTML uses onsite before online');
if (getenv('HTP_RENDER_PATH')) file_put_contents(getenv('HTP_RENDER_PATH'),$html);

/* Canonical tab selection, independent public modules and cache boundaries. */
$GLOBALS['options']['main'] = array('timezone'=>'Europe/Paris','seasons'=>array(
    '2026'=>array('published'=>'1','calendar_visible'=>'1','retail_tariffs_visible'=>'1','group_tariffs_visible'=>'0','tariffs'=>$visitor),
    '2027'=>array('published'=>'0','calendar_visible'=>'0','retail_tariffs_visible'=>'0','groups_schedule_visible'=>'1','group_tariffs_visible'=>'1','tariffs'=>array('groups'=>$rows)),
));
Parcs_HT_Display_Policy::filter_main_option($GLOBALS['options']['main']);
check11512(Parcs_HT_Public_Seasons::visible_years()===array('2026'), 'visitor calendar selector excludes group-only year');
check11512(Parcs_HT_Public_Seasons::visible_years(true)===array('2027'), 'group selector does not require public visitor calendar');
$selector = new ReflectionMethod('Parcs_HT_Public_Seasons','years_for_kind');
$selector->setAccessible(true);
check11512($selector->invoke(null,'tariffs')===array('2026','2027'), 'tariff selector follows independent published grids');
check11512($selector->invoke(null,'core')===array('2026'), 'outer calendar selector remains independent from tariff tabs');
$zone = new DateTimeZone('Europe/Paris');
$boundary = new DateTimeImmutable('2027-03-29 00:00:00',$zone);
$settings = array('timezone'=>'Europe/Paris','seasons'=>array(
    '2026'=>array('public_display_until'=>'2027-03-29'),
    '2027'=>array('public_display_from'=>'2027-03-29','public_display_until'=>'2027-11-08'),
));
$stamp = $boundary->getTimestamp();
check11512(Parcs_HT_Public_Visibility::next_transition_timestamp($settings,$stamp-1)===$stamp, 'next transition is local midnight, including daylight saving time');
check11512(Parcs_HT_Public_Visibility::next_transition_timestamp($settings,$stamp)===(new DateTimeImmutable('2027-11-08 00:00:00',$zone))->getTimestamp(), 'the next cutoff is scheduled after the current boundary');
check11512(Parcs_HT_Public_Visibility::next_transition_timestamp($settings,(new DateTimeImmutable('2027-11-08 00:00:00',$zone))->getTimestamp())===0, 'no transition after last cutoff');
