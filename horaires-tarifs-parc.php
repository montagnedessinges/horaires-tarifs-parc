<?php
/**
 * Plugin Name: Gestion du parc
 * Description: Gestion centralisée des horaires, calendriers, tarifs, événements, devis et outils du parc.
 * Version: 1.21.15
 * Update URI: https://github.com/montagnedessinges/horaires-tarifs-parc
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: Tanguy Huriez – Montagne des Singes
 * Text Domain: horaires-tarifs-parc
 */

if (!defined('ABSPATH')) { exit; }

define('PARCS_HT_VERSION', '1.21.15');
define('PARCS_HT_FILE', __FILE__);
define('PARCS_HT_DIR', plugin_dir_path(__FILE__));
define('PARCS_HT_URL', plugin_dir_url(__FILE__));
define('PARCS_HT_DISPLAY_NAME', 'Gestion du parc');

require_once PARCS_HT_DIR . 'includes/class-parcs-ht-defaults.php';
require_once PARCS_HT_DIR . 'includes/class-parcs-ht-schedule.php';
require_once PARCS_HT_DIR . 'includes/class-parcs-ht-wordpress-events.php';
Parcs_HT_WordPress_Events::init();
require_once PARCS_HT_DIR . 'includes/class-parcs-ht-shortcode-registry.php';
require_once PARCS_HT_DIR . 'includes/class-parcs-ht-bootstrap.php';
require_once PARCS_HT_DIR . 'includes/class-parcs-ht-slot-last-entry.php';
require_once PARCS_HT_DIR . 'includes/class-parcs-ht-http-ssl.php';
require_once PARCS_HT_DIR . 'includes/class-parcs-ht-tariff-seasons.php';
require_once PARCS_HT_DIR . 'includes/class-parcs-ht-season-status.php';
require_once PARCS_HT_DIR . 'includes/class-parcs-ht-tariff-identities.php';
require_once PARCS_HT_DIR . 'includes/class-parcs-ht-group-tariff-settings.php';
require_once PARCS_HT_DIR . 'includes/class-parcs-ht-group-quotes.php';
require_once PARCS_HT_DIR . 'includes/class-parcs-ht-group-quote-state-normalizer.php';
require_once PARCS_HT_DIR . 'includes/class-parcs-ht-quote-languages.php';
require_once PARCS_HT_DIR . 'includes/class-parcs-ht-quote-gate.php';
require_once PARCS_HT_DIR . 'includes/class-parcs-ht-group-tariffs.php';
require_once PARCS_HT_DIR . 'includes/class-parcs-ht-tariff-display.php';
require_once PARCS_HT_DIR . 'includes/class-parcs-ht-payment-channels.php';
require_once PARCS_HT_DIR . 'includes/class-parcs-ht-display-policy.php';
require_once PARCS_HT_DIR . 'includes/class-parcs-ht-public-visibility.php';
require_once PARCS_HT_DIR . 'includes/class-parcs-ht-public-content.php';
require_once PARCS_HT_DIR . 'includes/class-parcs-ht-ai-google.php';
require_once PARCS_HT_DIR . 'includes/class-parcs-ht-calendar-semantic.php';
require_once PARCS_HT_DIR . 'includes/class-parcs-ht-cf7-form-11712.php';
require_once PARCS_HT_DIR . 'includes/class-parcs-ht-popup-1200.php';
require_once PARCS_HT_DIR . 'includes/class-parcs-ht-group-portal.php';
require_once PARCS_HT_DIR . 'includes/class-parcs-ht-cse.php';
require_once PARCS_HT_DIR . 'includes/class-parcs-ht-shortcode-composer.php';
require_once PARCS_HT_DIR . 'includes/class-parcs-ht-tariff-public-fixes.php';
require_once PARCS_HT_DIR . 'includes/class-parcs-ht-tariff-shared-1168.php';
require_once PARCS_HT_DIR . 'includes/class-parcs-ht-guide-stats.php';
require_once PARCS_HT_DIR . 'includes/class-parcs-ht-pedagogical-guides.php';
require_once PARCS_HT_DIR . 'includes/class-parcs-ht-discovery-voucher.php';
require_once PARCS_HT_DIR . 'includes/class-parcs-ht-guide-appearance.php';
require_once PARCS_HT_DIR . 'includes/class-parcs-ht-advent.php';
require_once PARCS_HT_DIR . 'includes/class-parcs-ht-advent-appearance.php';
require_once PARCS_HT_DIR . 'includes/class-parcs-ht-advent-ux.php';
require_once PARCS_HT_DIR . 'includes/class-parcs-ht-public-seasons.php';
require_once PARCS_HT_DIR . 'includes/class-parcs-ht-stability-11511.php';
Parcs_HT_HTTP_SSL::init();
Parcs_HT_Tariff_Seasons::init();
Parcs_HT_Season_Status::init();
Parcs_HT_Tariff_Identities::init();
Parcs_HT_Group_Tariff_Settings::init();
Parcs_HT_Group_Quote_State_Normalizer::init();
Parcs_HT_Payment_Channels::init();
Parcs_HT_Display_Policy::init();
Parcs_HT_Public_Visibility::init();
require_once PARCS_HT_DIR . 'includes/class-parcs-ht-ai-abilities.php';
Parcs_HT_AI_Abilities::init();
Parcs_HT_Public_Content::init();
Parcs_HT_AI_Google::init();
Parcs_HT_Calendar_Semantic::init();
Parcs_HT_CF7_Form_11712::init();
Parcs_HT_Popup_1200::init();
Parcs_HT_Public_Seasons::init();
Parcs_HT_Stability_11511::init();

register_activation_hook(__FILE__, array('Parcs_HT_Defaults', 'activate'));
register_deactivation_hook(__FILE__, static function () {
    wp_clear_scheduled_hook('parcs_ht_gbp_daily_sync');
    require_once PARCS_HT_DIR . 'includes/class-parcs-ht-health.php';
    Parcs_HT_Health::deactivate();
});

add_action('updated_option', static function ($option, $old_value, $value) {
    unset($old_value);
    if ($option === Parcs_HT_Defaults::OPTION && is_array($value)) {
        Parcs_HT_Defaults::refresh_popup_flag($value);
        update_option('parcs_ht_export_revision', (int)get_option('parcs_ht_export_revision', 0) + 1, false);
        if (!wp_next_scheduled('parcs_ht_pregenerate_exports')) wp_schedule_single_event(time() + 10, 'parcs_ht_pregenerate_exports');
    }
}, 10, 3);
add_action('added_option', static function ($option, $value) {
    if ($option === Parcs_HT_Defaults::OPTION && is_array($value)) {
        Parcs_HT_Defaults::refresh_popup_flag($value);
        update_option('parcs_ht_export_revision', 1, false);
        if (!wp_next_scheduled('parcs_ht_pregenerate_exports')) wp_schedule_single_event(time() + 10, 'parcs_ht_pregenerate_exports');
    }
}, 10, 2);

// Une mise à jour de l'extension doit invalider le HTML public mis en cache :
// les anciennes versions du portail Groupes pouvaient encore contenir un message
// d'indisponibilité qui n'existe plus dans le renderer actuel.
add_action('upgrader_process_complete', static function ($upgrader, $options) {
    unset($upgrader);
    if (!is_array($options) || ($options['type'] ?? '') !== 'plugin' || ($options['action'] ?? '') !== 'update') return;
    $plugins = isset($options['plugins']) && is_array($options['plugins']) ? $options['plugins'] : array();
    if (!in_array(plugin_basename(PARCS_HT_FILE), $plugins, true)) return;
    do_action('litespeed_purge_all');
}, 10, 2);

add_action('wp_enqueue_scripts', static function () {
    if (is_admin()) return;
    wp_enqueue_style(
        'parcs-ht-shortcodes-white-section',
        PARCS_HT_URL . 'assets/shortcodes-white-section.css',
        array(),
        PARCS_HT_VERSION
    );
}, 95);

add_action('wp_footer', static function () {
    if (!wp_script_is('parcs-ht-frontend', 'enqueued')) return;
    wp_enqueue_script('parcs-ht-frontend-i18n', PARCS_HT_URL . 'assets/frontend-i18n.js', array('parcs-ht-frontend'), PARCS_HT_VERSION, true);
    wp_enqueue_script('parcs-ht-display-state', PARCS_HT_URL . 'assets/display-state.js', array('parcs-ht-frontend'), PARCS_HT_VERSION, true);
    wp_enqueue_script('parcs-ht-status-sync', PARCS_HT_URL . 'assets/status-sync.js', array('parcs-ht-display-state','parcs-ht-slot-last-entry-frontend'), PARCS_HT_VERSION, true);
}, 2);

add_action('admin_enqueue_scripts', static function ($hook) {
    if ($hook !== 'toplevel_page_parcs-horaires-tarifs' || !wp_script_is('parcs-ht-tariff-seasons-admin', 'enqueued')) return;
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Sélection d’aperçu en lecture seule ; aucun enregistrement n’est effectué depuis ce paramètre.
    $year = isset($_GET['season']) ? sanitize_text_field(wp_unslash($_GET['season'])) : '';
    $settings = Parcs_HT_Defaults::settings($year);
    wp_add_inline_script('parcs-ht-tariff-seasons-admin', 'window.ParcsHTTariffSeasonAdmin=' . wp_json_encode(array('tariffs'=>(array)($settings['tariffs'] ?? array()))) . ';', 'before');
}, 90);

add_action('plugins_loaded', static function () {
    $doing_cron = function_exists('wp_doing_cron') && wp_doing_cron();
    if (!is_admin() && !$doing_cron) return;
    require_once PARCS_HT_DIR . 'includes/class-parcs-ht-gbp-plan.php';
    require_once PARCS_HT_DIR . 'includes/class-parcs-ht-gbp.php';
    Parcs_HT_GBP::init();
}, 1);

add_action('plugins_loaded', static function () {
    Parcs_HT_Bootstrap::init();
    Parcs_HT_Advent::init();
    Parcs_HT_Advent_Appearance::init();
    Parcs_HT_Advent_UX::init();
    if (is_admin()) {
        require_once PARCS_HT_DIR . 'includes/class-parcs-ht-group-tariff-switch-admin.php';
        require_once PARCS_HT_DIR . 'includes/class-parcs-ht-quote-page-save.php';
        require_once PARCS_HT_DIR . 'includes/class-parcs-ht-admin-groups.php';
        require_once PARCS_HT_DIR . 'includes/class-parcs-ht-admin-overview.php';
        require_once PARCS_HT_DIR . 'includes/class-parcs-ht-admin-navigation.php';
        require_once PARCS_HT_DIR . 'includes/class-parcs-ht-admin-year-context.php';
        require_once PARCS_HT_DIR . 'includes/class-parcs-ht-admin-schedule.php';
        require_once PARCS_HT_DIR . 'includes/class-parcs-ht-admin-periods.php';
        require_once PARCS_HT_DIR . 'includes/class-parcs-ht-admin-periods-routing.php';
        require_once PARCS_HT_DIR . 'includes/class-parcs-ht-admin-retail-tariffs.php';
        require_once PARCS_HT_DIR . 'includes/class-parcs-ht-admin-group-tariffs.php';
        require_once PARCS_HT_DIR . 'includes/class-parcs-ht-admin-group-quotes-1177.php';
        require_once PARCS_HT_DIR . 'includes/class-parcs-ht-admin-guides-1178.php';
        require_once PARCS_HT_DIR . 'includes/class-parcs-ht-admin-communication-1179.php';
        require_once PARCS_HT_DIR . 'includes/class-parcs-ht-popup-admin-1200.php';
        require_once PARCS_HT_DIR . 'includes/class-parcs-ht-save-integrity.php';
        require_once PARCS_HT_DIR . 'includes/class-parcs-ht-admin-shortcode-preview.php';
        require_once PARCS_HT_DIR . 'includes/class-parcs-ht-schedule-csv.php';
        require_once PARCS_HT_DIR . 'includes/class-parcs-ht-backup-import.php';
        require_once PARCS_HT_DIR . 'includes/class-parcs-ht-admin.php';
        require_once PARCS_HT_DIR . 'includes/class-parcs-ht-advent-admin.php';
        Parcs_HT_Group_Tariff_Switch_Admin::init();
        Parcs_HT_Quote_Page_Save::init();
        Parcs_HT_Admin_Overview::init();
        Parcs_HT_Admin_Navigation::init();
        Parcs_HT_Admin_Year_Context::init();
        Parcs_HT_Admin_Schedule::init();
        Parcs_HT_Admin_Periods::init();
        Parcs_HT_Admin_Periods_Routing::init();
        Parcs_HT_Admin_Retail_Tariffs::init();
        Parcs_HT_Admin_Group_Tariffs::init();
        Parcs_HT_Admin_Group_Quotes_1177::init();
        Parcs_HT_Admin_Guides_1178::init();
        Parcs_HT_Admin_Communication_1179::init();
        Parcs_HT_Popup_Admin_1200::init();
        Parcs_HT_Save_Integrity::init();
        Parcs_HT_Admin::init();
        Parcs_HT_Admin_Groups::init();
        Parcs_HT_Admin_Shortcode_Preview::init();
        Parcs_HT_Advent_Admin::init();
        Parcs_HT_Schedule_CSV::init();
        Parcs_HT_Backup_Import::init();
        add_action('admin_footer', static function () {
            if (!current_user_can('manage_options')) return;
            // phpcs:disable WordPress.Security.NonceVerification.Recommended -- Sélection d'écran et de saison en lecture seule.
            $page = isset($_GET['page']) ? sanitize_key(wp_unslash($_GET['page'])) : '';
            $year = isset($_GET['season']) ? sanitize_text_field(wp_unslash($_GET['season'])) : '';
            // phpcs:enable WordPress.Security.NonceVerification.Recommended
            if ($page !== Parcs_HT_Admin::PAGE) return;
            $settings = Parcs_HT_Defaults::settings($year);
            $active_year = isset($settings['active_season_year']) ? (string)$settings['active_season_year'] : (string)($settings['general']['year'] ?? '');
            echo '<div id="htp-schedule-csv-controls" hidden>';
            Parcs_HT_Schedule_CSV::render_controls($active_year);
            echo '</div>';
            Parcs_HT_Schedule_CSV::render_external_form($active_year);
            ?>
            <script>
            (function(){var box=document.getElementById('htp-schedule-csv-controls'),panel=document.getElementById('htp-regular');if(!box||!panel)return;box.hidden=false;panel.insertBefore(box,panel.children.length>2?panel.children[2]:null);}());
            </script>
            <?php
        }, 50);
        add_action('admin_notices', static function () {
            // phpcs:disable WordPress.Security.NonceVerification.Recommended -- Message de confirmation uniquement.
            if (!isset($_GET['page'], $_GET['csv_imported']) || sanitize_key(wp_unslash($_GET['page'])) !== Parcs_HT_Admin::PAGE || sanitize_text_field(wp_unslash($_GET['csv_imported'])) !== '1') return;
            // phpcs:enable WordPress.Security.NonceVerification.Recommended
            echo '<div class="notice notice-success is-dismissible"><p>Le CSV horaires & calendrier a été importé. Une révision de sécurité a été créée avant l’import.</p></div>';
        });
        add_action('admin_menu', static function () {
            global $menu;
            foreach ((array) $menu as $index => $item) {
                if (isset($item[2]) && $item[2] === Parcs_HT_Admin::PAGE) {
                    $menu[$index][0] = PARCS_HT_DISPLAY_NAME;
                    $menu[$index][3] = PARCS_HT_DISPLAY_NAME;
                    break;
                }
            }
        }, 99);
        Parcs_HT_Defaults::maybe_upgrade();
        if (get_option('parcs_ht_tariff_seasons_migrated_193', '0') !== '1') {
            $all = get_option(Parcs_HT_Defaults::OPTION, array());
            if (is_array($all) && !empty($all['seasons']) && is_array($all['seasons']) && isset($all['tariffs']) && is_array($all['tariffs'])) {
                $changed = false;
                foreach ($all['seasons'] as &$season) {
                    if (!is_array($season)) continue;
                    if (!isset($season['tariffs']) || !is_array($season['tariffs'])) { $season['tariffs'] = $all['tariffs']; $changed = true; }
                }
                unset($season);
                if ($changed) update_option(Parcs_HT_Defaults::OPTION, $all, false);
            }
            update_option('parcs_ht_tariff_seasons_migrated_193', '1', false);
        }
    }
    Parcs_HT_Group_Tariffs::init();
    Parcs_HT_Group_Portal::init();
    Parcs_HT_CSE::init();
    Parcs_HT_Tariff_Display::init();
    Parcs_HT_Shortcode_Composer::init();
    Parcs_HT_Tariff_Public_Fixes::init();
    Parcs_HT_Tariff_Shared_1168::init();
    Parcs_HT_Guide_Stats::init();
    Parcs_HT_Pedagogical_Guides::init();
    Parcs_HT_Discovery_Voucher::init();
    Parcs_HT_Guide_Appearance::init();
    Parcs_HT_Group_Quotes::init();
    add_action('wp_enqueue_scripts', array('Parcs_HT_Group_Quotes', 'assets'), 30);
    Parcs_HT_Quote_Languages::init();
    Parcs_HT_Quote_Gate::init();
    Parcs_HT_Slot_Last_Entry::init();
    $doing_cron = function_exists('wp_doing_cron') && wp_doing_cron();
    if (is_admin() || $doing_cron) {
        require_once PARCS_HT_DIR . 'includes/class-parcs-ht-verifier.php';
        Parcs_HT_Verifier::init();
        require_once PARCS_HT_DIR . 'includes/class-parcs-ht-health.php';
        Parcs_HT_Health::init();
        require_once PARCS_HT_DIR . 'includes/class-parcs-ht-updater.php';
        Parcs_HT_Updater::init();
    }
});
