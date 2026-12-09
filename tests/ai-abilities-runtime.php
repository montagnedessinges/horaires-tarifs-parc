<?php
/** Standalone runtime contract; no real WordPress, network or option writes. */
define('ABSPATH', __DIR__);
$GLOBALS['hooks'] = array();
$GLOBALS['registered'] = array();
$GLOBALS['categories'] = array();
$GLOBALS['can_manage'] = false;
function add_action($name, $cb) { $GLOBALS['hooks'][$name] = $cb; }
function wp_register_ability_category($slug, $args) { $GLOBALS['categories'][$slug] = $args; }
function wp_register_ability($name, $args) { $GLOBALS['registered'][$name] = $args; }
function __($s, $domain = '') { return $s; }
function current_user_can($cap) { return $cap === 'manage_options' && $GLOBALS['can_manage']; }
class WP_Error {
    public $code;
    public function __construct($code, $message = '', $data = array()) { $this->code = $code; }
}
final class Parcs_HT_Public_Visibility {
    public static function calendar_years() { return array('2026'); }
    public static function retail_years() { return array(); }
    public static function group_schedule_years() { return array('2027'); }
    public static function group_tariff_years() { return array('2027'); }
}
function ai_ability_expect($ok, $message) { if (!$ok) throw new RuntimeException($message); }
$root = getenv('PLUGIN_ROOT') ?: dirname(__DIR__);
require_once $root . '/includes/class-parcs-ht-ai-abilities.php';
Parcs_HT_AI_Abilities::init();
ai_ability_expect(count($GLOBALS['hooks']) === 2, 'Only the native registry hooks may be added');
if (getenv('HTP_AI_PROBE_DISABLED') === '1') define('PARCS_HT_ENABLE_AI_ABILITIES', false);
call_user_func($GLOBALS['hooks']['wp_abilities_api_categories_init']);
call_user_func($GLOBALS['hooks']['wp_abilities_api_init']);
if (defined('PARCS_HT_ENABLE_AI_ABILITIES')) {
    ai_ability_expect(!$GLOBALS['registered'] && !$GLOBALS['categories'], 'Explicit opt-out prevents registration');
    $GLOBALS['can_manage'] = true;
    ai_ability_expect(Parcs_HT_AI_Abilities::read_public_seasons() instanceof WP_Error, 'Opt-out denies even administrators');
    echo "AI abilities probe: explicit opt-out OK.\n";
    return;
}
ai_ability_expect(count($GLOBALS['registered']) === 1 && count($GLOBALS['categories']) === 1, 'Only one probe may be registered');
$ability = $GLOBALS['registered'][Parcs_HT_AI_Abilities::NAME];
ai_ability_expect($ability['meta']['annotations']['readonly'] === true && $ability['meta']['annotations']['destructive'] === false, 'Read-only annotation required');
$GLOBALS['can_manage'] = false;
ai_ability_expect(call_user_func($ability['permission_callback']) === false && call_user_func($ability['execute_callback']) instanceof WP_Error, 'Unauthorized callers denied even when invoking directly');
$GLOBALS['can_manage'] = true;
ai_ability_expect(call_user_func($ability['permission_callback']) === true, 'Authorized administrator allowed');
ai_ability_expect(call_user_func($ability['execute_callback']) === array('calendar'=>array('2026'), 'individual_tariffs'=>array(), 'group_schedule'=>array('2027'), 'group_tariffs'=>array('2027')), 'Respect independent public modules and allow only projected years');
echo "AI abilities probe: default discovery, permissions and public projection OK.\n";
