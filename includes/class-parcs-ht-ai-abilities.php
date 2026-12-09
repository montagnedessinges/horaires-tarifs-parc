<?php

if (!defined('ABSPATH')) { exit; }

/**
 * Administrator-only WordPress Abilities API discovery probe. No new settings, REST routes,
 * frontend output, write callbacks or third-party requests.
 */
final class Parcs_HT_AI_Abilities {
    const NAME = 'gestion-du-parc/public-seasons';

    public static function init() {
        // WordPress < 6.9 must continue to work without the Abilities API.
        if (!function_exists('wp_register_ability') || !function_exists('wp_register_ability_category')) return;
        add_action('wp_abilities_api_categories_init', array(__CLASS__, 'register_category'));
        add_action('wp_abilities_api_init', array(__CLASS__, 'register_ability'));
    }

    private static function enabled() {
        // The authorized discovery test needs no wp-config edit. The explicit
        // constant remains an emergency opt-out; execution still requires manage_options.
        return !defined('PARCS_HT_ENABLE_AI_ABILITIES') || PARCS_HT_ENABLE_AI_ABILITIES === true;
    }

    public static function register_category() {
        if (!self::enabled()) return;
        wp_register_ability_category('gestion-du-parc', array(
            'label'=>__('Gestion du parc', 'horaires-tarifs-parc'),
            'description'=>__('Read-only diagnostics for park publication settings.', 'horaires-tarifs-parc'),
        ));
    }

    public static function register_ability() {
        if (!self::enabled()) return;
        $years = array('type'=>'array', 'items'=>array('type'=>'string', 'pattern'=>'^20[0-9]{2}$'));
        wp_register_ability(self::NAME, array(
            'label'=>__('Read published park seasons', 'horaires-tarifs-parc'),
            'description'=>__('Lists effective public years per module for this site only. Does not read visitor records, credentials, drafts or change anything.', 'horaires-tarifs-parc'),
            'category'=>'gestion-du-parc',
            'output_schema'=>array(
                'type'=>'object',
                'properties'=>array(
                    'calendar'=>$years,
                    'individual_tariffs'=>$years,
                    'group_schedule'=>$years,
                    'group_tariffs'=>$years,
                ),
                'required'=>array('calendar','individual_tariffs','group_schedule','group_tariffs'),
                'additionalProperties'=>false,
            ),
            'permission_callback'=>array(__CLASS__, 'allowed'),
            'execute_callback'=>array(__CLASS__, 'read_public_seasons'),
            'meta'=>array(
                'public'=>true,
                'show_in_rest'=>true,
                'annotations'=>array('readonly'=>true,'destructive'=>false,'idempotent'=>true),
            ),
        ));
    }

    public static function allowed($input = null) {
        unset($input);
        return self::enabled() && current_user_can('manage_options');
    }

    public static function read_public_seasons($input = null) {
        if (!self::allowed($input)) return new WP_Error('parcs_ht_ability_forbidden', __('Access denied.', 'horaires-tarifs-parc'), array('status'=>403));
        return array(
            'calendar'=>array_values(Parcs_HT_Public_Visibility::calendar_years()),
            'individual_tariffs'=>array_values(Parcs_HT_Public_Visibility::retail_years()),
            'group_schedule'=>array_values(Parcs_HT_Public_Visibility::group_schedule_years()),
            'group_tariffs'=>array_values(Parcs_HT_Public_Visibility::group_tariff_years()),
        );
    }
}
