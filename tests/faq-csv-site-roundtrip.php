<?php
/** Standalone CLI regression test for FAQ CSV. */
define('ABSPATH', dirname(__DIR__));
final class Parcs_HT_FAQ { const PAGE = 'faq'; const OPTION = 'faq'; const REVISIONS_OPTION = 'faq-revisions'; }
function get_current_user_id() { return 7; }
function current_user_can($permission) { return $permission === 'manage_options'; }
function check_admin_referer($action) { if (!$action) throw new RuntimeException('Invalid action'); }
function get_option($key, $default = false) { return $GLOBALS['opts'][$key] ?? $default; }
function update_option($key, $val, $autoload = null) { $GLOBALS['opts'][$key] = $val; return true; }
function get_transient($key) { return $GLOBALS['transients'][$key] ?? false; }
function set_transient($key, $val, $expiration) { $GLOBALS['transients'][$key] = $val; }
function delete_transient($key) { unset($GLOBALS['transients'][$key]); }
function wp_generate_password($length, $special, $extra) { return 'sample'; }
function do_action(...$ignored) {}
function wp_unslash($value) { return $value; }
function sanitize_text_field($s) { return trim(strip_tags((string)$s)); }
function sanitize_textarea_field($s) { return trim(strip_tags((string)$s)); }
function wp_strip_all_tags($s) { return strip_tags($s); }
function remove_accents($s) { return strtr($s, ['é'=>'e','É'=>'E','è'=>'e','ê'=>'e','à'=>'a','û'=>'u']); }
function wp_kses_post($s) { return $s; }
function esc_url_raw($s) { return $s; }
function wp_parse_url($s, $component) { return parse_url($s, $component); }
function wp_json_encode($v) { return json_encode($v); }
function add_query_arg($args, $url) { return $url . '?' . http_build_query($args); }
function admin_url($path) { return 'https://example.test/' . $path; }
final class Redirected extends Exception {}
function wp_safe_redirect($url) { throw new Redirected($url); }
require dirname(__DIR__) . '/includes/class-parcs-ht-faq-csv-1191.php';

function invoke($name, ...$args) {
    $method = new ReflectionMethod(Parcs_HT_FAQ_CSV_1191::class, $name);
    $method->setAccessible(true);
    return $method->invoke(null, ...$args);
}
function expect($test, $message) { if (!$test) throw new RuntimeException($message); }
function parse_test($header, $values, $site, $delimiter, $sheet = false) {
    $path = tempnam(sys_get_temp_dir(), 'faq-csv');
    try {
        $h = fopen($path, 'wb');
        fwrite($h, "\xEF\xBB\xBF");
        if ($sheet) { fputcsv($h, ['Titre FAQ'], $delimiter, '"', ''); fputcsv($h, ['Sous-titre'], $delimiter, '"', ''); }
        fputcsv($h, $header, $delimiter, '"', '');
        foreach ($values as $row) fputcsv($h, $row, $delimiter, '"', '');
        fclose($h);
        return invoke('parse_csv', $path, $site);
    } finally { unlink($path); }
}

expect(invoke('normalize_site_code', ' ab19 ') === 'AB19', 'Generic site code');
expect(invoke('normalize_site_code', []) === '', 'Reject arrays');
expect(invoke('normalize_site_code', 'allow-me') === '', 'Reject ambiguous prefixes');
$header = ['ID stable','Question canonique FR','Réponse courte FR','Statut','Usage / visibilité'];
$base = ['AB19-OUV-001','Comment venir ?','<p>Bienvenue.</p>','Validé','FAQ publique / IA'];
$parsed = parse_test($header, [$base], 'AB19', ',', true);
expect($parsed[0]['ID stable'] === $base[0], 'Google Sheets two-line preamble + narrow CSV accepted');
try {
    parse_test($header, [$base, ['FDS-VIS-002','Question','Réponse','Validé','FAQ publique']], 'AB19', ',', true);
    throw new RuntimeException('A mixed-site file must not be accepted');
} catch (Redirected $e) { expect(strpos($e->getMessage(), 'faq_csv_error=1') !== false, 'Wrong-site rejected'); }

$extended = array_merge($parsed[0], [
    'Catégorie'=>'Horaires','Catégorie EN'=>'Hours (test)','Catégorie DE'=>'Zeiten (Test)',
    'Question canonique EN'=>'When?', 'Question canonique DE'=>'Wann?',
    'Réponse courte EN'=>"<p>EN first line.\nSecond line.</p>", 'Réponse courte DE'=>'Deutsch',
    'Variantes / formulations IA FR'=>'Horaires ? | Heure ?', 'Variantes / formulations IA EN'=>'when | time', 'Variantes / formulations IA DE'=>'wann',
    'Lien de redirection FR'=>'https://example.test/fr','Lien de redirection EN'=>'https://example.test/en','Lien de redirection DE'=>'https://example.test/de',
    'Texte bouton FR'=>'Bouton style','Texte bouton EN'=>'English button','Texte bouton DE'=>'Deutscher Knopf',
    'Libellé du lien FR'=>'Lien FR', 'Libellé du lien EN'=>'English link', 'Libellé du lien DE'=>'Deutscher Link',
    'Mode FAQ'=>'answer_link','Donnée dynamique ?'=>'1', 'Vérifié le'=>'2026-12-15', 'Notes / garde-fou'=>'=formule écrite',
]);
$item = invoke('import_row', $extended, 42);
$export = invoke('export_record', $item, 'AB19');
expect($export['Code du site'] === 'AB19' && !isset($export['google']), 'Site code exported, not Google settings');
$export_values = array_map(static function ($val) { return invoke('encode_export_cell', $val); }, $export);
expect($export_values['Notes / garde-fou'] === "'=formule écrite", 'Formula-like cell escaped');
$roundtrip = parse_test(array_keys($export), [$export_values], 'AB19', ';');
$restored = invoke('import_row', $roundtrip[0], 0);
foreach ($item as $key => $expected) {
    if ($key === 'remote_order') continue;
    expect(($restored[$key] ?? null) === $expected, 'CSV round-trip field: ' . $key . '; expected ' . json_encode($expected) . '; got ' . json_encode($restored[$key] ?? null));
}

$GLOBALS['opts'] = ['parcs_ht_faq_csv_site_code'=>'AB19','faq'=>['items'=>[$item]]];
$changed = $item;
$changed['answer']['en'] = 'Changed!';
$other = $item;
$other['id'] = 'AB19-SECOND';
$other['enabled'] = '0';
$other['remote_order'] = 1;
update_option('faq', ['items'=>[$item,$other]]);
$_POST = ['selected'=>[$item['id']]];
$transient_key = 'parcs_ht_faq_csv_preview_7';
$preview = ['park_code'=>'AB19','items_fingerprint'=>invoke('items_fingerprint', get_option('faq')),'rows'=>[['publishable'=>true,'id'=>$item['id'],'item'=>$changed]]];
set_transient($transient_key, array_merge($preview, ['items_fingerprint'=>'stale']), 60);
try {
    Parcs_HT_FAQ_CSV_1191::apply_csv();
    throw new RuntimeException('Stale preview accepted');
} catch (Redirected $e) { expect(strpos($e->getMessage(), 'faq_csv_error=1') !== false, 'Stale preview rejected'); }
expect(get_option('faq')['items'][0]['answer']['en'] === $item['answer']['en'], 'No stale write');
set_transient($transient_key, $preview, 60);
try {
    Parcs_HT_FAQ_CSV_1191::apply_csv();
    throw new RuntimeException('Successful apply redirect absent');
} catch (Redirected $e) { expect(strpos($e->getMessage(), 'csv_imported=1') !== false, 'Explicit apply succeeded'); }
$updated = array_column(get_option('faq')['items'], null, 'id');
expect($updated[$item['id']]['answer']['en'] === 'Changed!', 'Imported change stored');
expect($updated[$item['id']]['remote_order'] === 42, 'Existing sort order preserved');
expect($updated[$other['id']] === $other, 'Absent disabled row stays untouched');
expect(get_option('faq-revisions')[0]['items'][0] === $item, 'Revision created before apply');
echo "FAQ CSV exit conditions, multilingual round trip and apply checks passed.\n";
