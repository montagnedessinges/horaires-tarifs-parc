<?php
/** Disposable WordPress CI only. */
if (!defined('ABSPATH') || !defined('WP_CLI') || !WP_CLI) exit(1);
function ai_wp_expect($ok, $message) { if (!$ok) throw new RuntimeException($message); }
ai_wp_expect(function_exists('wp_has_ability') && function_exists('wp_get_ability'), 'Real WordPress Abilities API is required for this CI check');
$name = Parcs_HT_AI_Abilities::NAME;
$enabled = defined('PARCS_HT_ENABLE_AI_ABILITIES') && PARCS_HT_ENABLE_AI_ABILITIES === true;
if (!$enabled) {
    ai_wp_expect(!wp_has_ability($name), 'Optional probe must not register by default');
    echo "PASS: native ability absent with the default configuration\n";
    return;
}
ai_wp_expect(wp_has_ability($name), 'Native ability failed to register');
$ability = wp_get_ability($name);
wp_set_current_user(0);
ai_wp_expect(is_wp_error($ability->execute()), 'Anonymous call to ability must be denied');
$administrator = get_user_by('login', 'admin');
ai_wp_expect($administrator && user_can($administrator, 'manage_options'), 'Missing test administrator');
wp_set_current_user($administrator->ID);
$before = get_option(Parcs_HT_Defaults::OPTION);
$result = $ability->execute();
$expected = array(
    'calendar'=>array_values(Parcs_HT_Public_Visibility::calendar_years()),
    'individual_tariffs'=>array_values(Parcs_HT_Public_Visibility::retail_years()),
    'group_schedule'=>array_values(Parcs_HT_Public_Visibility::group_schedule_years()),
    'group_tariffs'=>array_values(Parcs_HT_Public_Visibility::group_tariff_years()),
);
ai_wp_expect($result === $expected, 'Ability returned something other than the canonical public projections');
ai_wp_expect(get_option(Parcs_HT_Defaults::OPTION) === $before, 'Ability changed source settings');
echo "PASS: real WordPress ability registration, administrator permission and immutable projection\n";
