<?php
define('ABSPATH', __DIR__);
function esc_attr($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
$root = getenv('PLUGIN_ROOT') ?: dirname(__DIR__);
require_once $root . '/includes/class-parcs-ht-shortcodes.php';
require_once $root . '/includes/class-parcs-ht-tariff-display.php';
require_once $root . '/includes/class-parcs-ht-tariff-public-fixes.php';
require_once $root . '/includes/class-parcs-ht-tariff-shared-1168.php';
function export_controls_call($class, $method, $args) {
    $reflection = new ReflectionMethod($class, $method);
    $reflection->setAccessible(true);
    return $reflection->invokeArgs(null, $args);
}
foreach (array('fr','en','de') as $language) {
    foreach (array('2026','2027') as $year) {
        $tariffs = array('print'=>array('enabled'=>'1','pdf_enabled'=>'1'));
        foreach (array('Parcs_HT_Tariff_Shared_1168','Parcs_HT_Tariff_Public_Fixes') as $class) {
            if (export_controls_call($class, 'display_call', array('export_actions', array($tariffs,$language,$year))) !== '') throw new RuntimeException('Public tariff controls remain');
        }
        if (export_controls_call('Parcs_HT_Shortcodes','tariff_export_actions',array($tariffs,$language,$year)) !== '') throw new RuntimeException('Legacy tariff controls remain');
        if (export_controls_call('Parcs_HT_Shortcodes','schedule_export_button',array($language)) !== '') throw new RuntimeException('Calendar controls remain');
        $calendar = export_controls_call('Parcs_HT_Shortcodes','calendar',array('calendar-test',$language,''));
        if (strpos($calendar,'parcs-ht-calendar-grid') === false || strpos($calendar,'data-htp-next') === false || strpos($calendar,'parcs_ht_schedule_pdf') !== false) throw new RuntimeException('Calendar skeleton changed');
    }
}
foreach (array('schedule_pdf_endpoint','tariffs_pdf_endpoint','tariffs_print_endpoint','pregenerate_exports') as $method) {
    if (!(new ReflectionMethod('Parcs_HT_Shortcodes',$method))->isPublic()) throw new RuntimeException('Export endpoint removed');
}
echo "Public export controls: real reflection callers and calendar render OK.\n";

/* The migration deletes only the plugin's own reproducible cache files. */
function wp_upload_dir($time = null, $create = true) { return array('basedir'=>$GLOBALS['export_test_dir'],'error'=>false); }
function trailingslashit($value) { return rtrim($value,'/').'/'; }
function wp_delete_file($file) { return unlink($file); }
$base = sys_get_temp_dir().'/htp-legacy-exports-'.bin2hex(random_bytes(6));
$GLOBALS['export_test_dir'] = $base;
$dir = $base.'/horaires-tarifs-parc-exports';
mkdir($dir,0700,true);
$cache = array('planning-2026-fr-r1-v1.21.17.pdf','tarifs-landscape-2027-de-r3-v1.21.12.pdf','tarifs-portrait-2027-en-r2-v1.21.15.pdf.lock','planning-2027-en-r4-v1.21.14.pdf.tmp-AbC123');
$keep = array('brochure-2026.pdf','devis.pdf','planning-2026-fr.pdf','index.html','.htaccess');
foreach (array_merge($cache,$keep) as $name) file_put_contents($dir.'/'.$name,'test');
file_put_contents($base.'/planning-2026-fr-r1-v1.21.17.pdf','outside');
if (!Parcs_HT_Shortcodes::remove_legacy_export_cache()) throw new RuntimeException('Cache migration failed');
foreach ($cache as $name) if (file_exists($dir.'/'.$name)) throw new RuntimeException('Legacy public export remains: '.$name);
foreach ($keep as $name) if (!file_exists($dir.'/'.$name)) throw new RuntimeException('Unrelated file deleted: '.$name);
if (!file_exists($base.'/planning-2026-fr-r1-v1.21.17.pdf')) throw new RuntimeException('Outside-directory file deleted');
if (!Parcs_HT_Shortcodes::remove_legacy_export_cache()) throw new RuntimeException('Cleanup not idempotent');
foreach ($keep as $name) unlink($dir.'/'.$name);
unlink($base.'/planning-2026-fr-r1-v1.21.17.pdf');
rmdir($dir); rmdir($base);
echo "Legacy public export cache: scoped and idempotent cleanup OK.\n";
if (file_exists($root.'/includes/class-parcs-ht-ai-abilities.php')) throw new RuntimeException('Experimental MCP class present');
$bootstrap = file_get_contents($root.'/horaires-tarifs-parc.php');
if (strpos($bootstrap,'Parcs_HT_AI_Abilities') !== false || strpos($bootstrap,'class-parcs-ht-ai-abilities.php') !== false) throw new RuntimeException('Experimental MCP bootstrap present');
echo "MCP prototype absent from active plugin.\n";
