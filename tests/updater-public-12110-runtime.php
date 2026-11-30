<?php
// Public GitHub releases must work with a stale optional token.
define('ABSPATH', '/');
define('MINUTE_IN_SECONDS', 60);
define('PARCS_HT_VERSION', '1.21.9');
define('PARCS_HT_FILE', __DIR__ . '/../horaires-tarifs-parc.php');
define('PARCS_HT_DISPLAY_NAME', 'Gestion du parc');
$GLOBALS['stored'] = array('parcs_ht_github_token'=>'obsolete-token');
$GLOBALS['cache'] = array();
$GLOBALS['calls'] = array();
$GLOBALS['mode'] = 'public';
function get_option($k,$d=false){return $GLOBALS['stored'][$k]??$d;}
function update_option($k,$v,$autoload=null){$GLOBALS['stored'][$k]=$v;return true;}
function delete_option($k){unset($GLOBALS['stored'][$k]);return true;}
function get_site_transient($k){return $GLOBALS['cache'][$k]??false;}
function set_site_transient($k,$v,$ttl){$GLOBALS['cache'][$k]=$v;}
function delete_site_transient($k){unset($GLOBALS['cache'][$k]);}
function apply_filters($k,$v){return $v;}
function is_wp_error($x){return $x instanceof WP_Error;}
class WP_Error { public function __construct($code,$message){} }
function wp_remote_retrieve_response_code($r){return $r['code'];}
function wp_remote_retrieve_body($r){return $r['body'];}
function wp_remote_get($url,$args){
    $auth = isset($args['headers']['Authorization']);
    $GLOBALS['calls'][] = $auth;
    $ok = $GLOBALS['mode']==='public' ? !$auth : $auth;
    return array('code'=>$ok?200:($auth?401:404),'body'=>json_encode(array('tag_name'=>'v1.21.10','assets'=>array())));
}
function assert_updater($ok,$msg){if(!$ok)throw new RuntimeException($msg);}
require_once __DIR__.'/../includes/class-parcs-ht-updater.php';
$asset = array('url'=>'https://api.github.com/repos/montagnedessinges/horaires-tarifs-parc/releases/assets/123','browser_download_url'=>'https://github.com/montagnedessinges/horaires-tarifs-parc/releases/download/v1.21.10/horaires-tarifs-parc.zip');
$url = new ReflectionMethod('Parcs_HT_Updater','asset_download_url'); $url->setAccessible(true);
$headers = new ReflectionMethod('Parcs_HT_Updater','headers'); $headers->setAccessible(true);
assert_updater(Parcs_HT_Updater::latest_version()==='1.21.10','Public release available with stale token');
assert_updater($GLOBALS['calls']===array(false),'No token sent for public metadata');
assert_updater($url->invoke(null,$asset)===$asset['browser_download_url'],'Public download preferred');
assert_updater(!isset($headers->invoke(null,false,false)['Authorization']),'No auth on public asset requests');
Parcs_HT_Updater::clear_cache();
$GLOBALS['mode']='private'; $GLOBALS['calls']=array();
assert_updater(Parcs_HT_Updater::latest_version()==='1.21.10','Authenticated fallback preserved');
assert_updater($GLOBALS['calls']===array(false,true),'Only retry authenticated if necessary');
assert_updater($url->invoke(null,$asset)===$asset['url'],'Authenticated asset selected only for fallback');
assert_updater(Parcs_HT_Updater::has_stored_token(),'Stored token detected');
assert_updater(Parcs_HT_Updater::remove_stored_token() && !Parcs_HT_Updater::has_stored_token(),'Stored token removed');
assert_updater(!$GLOBALS['cache'],'Caches cleared after token removal');
echo "Public updater regression checks passed.\n";
