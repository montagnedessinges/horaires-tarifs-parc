<?php
// Tests ciblés de la politique CSV, sans installation ni écriture WordPress.
// Les fonctions WP sont simulées uniquement pour exercer le vrai analyseur et ses sanitizers.
define('ABSPATH', __DIR__ . '/');
final class Parcs_HT_Defaults { const OPTION = 'test_settings'; }
function get_option($key, $default = false) { return array('site_type' => $GLOBALS['park']); }
function sanitize_key($v) { return preg_replace('/[^a-z0-9_\\-]/', '', strtolower((string)$v)); }
function sanitize_text_field($v) { return trim(strip_tags((string)$v)); }
function sanitize_textarea_field($v) { return trim(strip_tags((string)$v)); }
function sanitize_title($v) { return strtolower(trim((string)$v)); }
function esc_url_raw($v, $protocols = null) { return trim((string)$v); }
function wp_timezone_string() { return 'Europe/Paris'; }
function wp_unslash($v) { return stripslashes($v); }
function wp_json_encode($v, $flags = 0) { return json_encode($v, $flags); }
require_once __DIR__ . '/../includes/class-parcs-ht-advent.php';
require_once __DIR__ . '/../includes/class-parcs-ht-advent-admin.php';
function check($ok, $message) { if (!$ok) throw new RuntimeException($message); }
$method = new ReflectionMethod('Parcs_HT_Advent_Admin', 'analyze_import');
$method->setAccessible(true);
foreach (array('mds', 'fds') as $park) {
    $GLOBALS['park'] = $park;
    $c = Parcs_HT_Advent::default_campaign('2026', $park, '2026', 'Test');
    $c = Parcs_HT_Advent::sanitize_campaign($c, $c);
    $c['teasing_site_visuel_source'] = 'wordpress';
    $c['teasing_site_visuel_url'] = 'https://example.test/teaser.jpg';
    $c['grand_jeu_pictogramme_url'] = 'https://example.test/picto.png';
    $c['contents']['jour_01']['reponse_d_fr'] = 'Ancienne réponse';
    $c['contents']['jour_01']['question_fr'] = 'Question';
    $c['contents']['jour_01']['visuel_source'] = 'wordpress';
    $c['contents']['jour_01']['visuel_url'] = 'https://example.test/visuel.jpg';
    $c['contents']['jour_01']['texte_post_override_fr'] = 'Démo';
    $c['results']['resultat_jour_01']['statut_resultat'] = 'publie';
    $c['results']['resultat_jour_01']['gagnant_facebook'] = 'Démo FB';
    $c['results']['resultat_jour_01']['gagnant_instagram'] = 'Démo IG';
    $c['results']['resultat_jour_01']['texte_resultat_override_fr'] = 'Démo';
    $c['partners']['partner'] = array_merge(Parcs_HT_Advent::default_partner(), array('partenaire_id'=>'partner','nom'=>'Partenaire','logo_source'=>'wordpress','logo_url'=>'https://example.test/logo.png'));
    $base = array('schema_version'=>'3','parc_code'=>$park,'campagne_id'=>'2026');
    $content = array_merge($base,array('type_ligne'=>'CONTENU','contenu_id'=>'jour_01'));
    $result = array_merge($base,array('type_ligne'=>'RESULTAT','resultat_id'=>'resultat_jour_01'));
    $analyze = static function ($rows, $current, $media = false) use ($method) { return $method->invoke(null,$rows,$current,$media); };
    $same = $analyze(array(array_merge($content,array('question_fr'=>'Question','reponse_d_fr'=>''))),$c);
    check(!$same['errors'] && $same['candidate'] === $c && $same['counts']['same'] === 1, 'Import identique ou cellule vide : '.$park);
    $report = $analyze(array(
        array_merge($content,array('reponse_d_fr'=>'[VIDER]','texte_post_override_fr'=>'[VIDER]','visuel_url'=>'https://example.test/autre.jpg','visuel_source'=>'url')),
        array_merge($result,array('gagnant_facebook'=>'[VIDER]','gagnant_instagram'=>'[VIDER]','texte_resultat_override_fr'=>'[VIDER]','statut_resultat'=>'brouillon','date_revelation_resultat'=>'2026-12-07')),
        array_merge($base,array('type_ligne'=>'PARTENAIRE','partenaire_id'=>'partner','logo_url'=>'https://example.test/autre-logo.png')),
        array_merge($base,array('type_ligne'=>'CAMPAGNE','teasing_site_visuel_url'=>'https://example.test/autre-teaser.png','grand_jeu_pictogramme_url'=>'https://example.test/autre-picto.png'))
    ),$c,true);
    check(!$report['errors'] && $report['confirm_result_changes'], 'Nettoyage avec confirmation : '.$park);
    $next = $report['candidate'];
    check($next['contents']['jour_01']['reponse_d_fr'] === '' && $next['contents']['jour_01']['texte_post_override_fr'] === '', 'Effacement textes : '.$park);
    check($next['results']['resultat_jour_01']['gagnant_facebook'] === '' && $next['results']['resultat_jour_01']['gagnant_instagram'] === '' && $next['results']['resultat_jour_01']['texte_resultat_override_fr'] === '', 'Effacement gagnants et résultat : '.$park);
    check($next['results']['resultat_jour_01']['statut_resultat'] === 'brouillon' && $next['results']['resultat_jour_01']['date_revelation_resultat'] === '2026-12-07', 'Statut et date : '.$park);
    check($next['contents']['jour_01']['visuel_url'] === $c['contents']['jour_01']['visuel_url'] && $next['contents']['jour_01']['visuel_source'] === 'wordpress', 'Visuel préservé : '.$park);
    check($next['partners']['partner']['logo_url'] === $c['partners']['partner']['logo_url'] && $next['partners']['partner']['logo_source'] === 'wordpress', 'Logo préservé : '.$park);
    check($next['teasing_site_visuel_url'] === $c['teasing_site_visuel_url'] && $next['grand_jeu_pictogramme_url'] === $c['grand_jeu_pictogramme_url'], 'Médias campagne préservés : '.$park);
    $noPublish = $analyze(array(array_merge($result,array('gagnant_facebook'=>'Gagnant validé','statut_resultat'=>'publie'))),$next);
    check(!$noPublish['errors'] && $noPublish['candidate']['results']['resultat_jour_01']['statut_resultat'] === 'brouillon', 'Publication manuelle : '.$park);
    $removePublished = $analyze(array(array_merge($result,array('gagnant_facebook'=>'[VIDER]'))),$c);
    check(!empty($removePublished['errors']), 'Ne pas effacer un gagnant publié sans retrait du statut : '.$park);
    $wrongPark = $analyze(array(array_merge($content,array('parc_code'=>$park === 'mds' ? 'fds' : 'mds'))),$c);
    check(!empty($wrongPark['errors']), 'Protection du parc : '.$park);
    $wrongCampaign = $analyze(array(array_merge($content,array('campagne_id'=>'2027'))),$c);
    check(!empty($wrongCampaign['errors']), 'Protection de campagne : '.$park);
    $protected = $analyze(array(array_merge($content,array('visuel_url'=>'[VIDER]'))),$c);
    check(!empty($protected['errors']), 'Effacement média interdit : '.$park);
    $protectedId = $analyze(array(array_merge($content,array('contenu_id'=>'[VIDER]'))),$c);
    check(!empty($protectedId['errors']), 'Effacement identifiant interdit : '.$park);
    echo "OK CSV Avent ".$park.PHP_EOL;
}
