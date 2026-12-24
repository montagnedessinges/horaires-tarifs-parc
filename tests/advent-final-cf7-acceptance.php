<?php
define('ABSPATH', __DIR__);
class Parcs_HT_Defaults { const OPTION='settings'; }
function get_option($key,$default=array()) { return $GLOBALS['opts'][$key] ?? $default; }
function sanitize_key($v) {return preg_replace('/[^a-z0-9_-]/','',strtolower($v));}
function sanitize_text_field($v) {return trim(strip_tags($v));}
function sanitize_textarea_field($v) {return trim(strip_tags($v));}
function esc_url_raw($v) {return $v;}
function wp_unslash($v) {return $v;}
function wp_strip_all_tags($v) {return strip_tags($v);}
function get_bloginfo($v) {return 'UTF-8';}
function wp_timezone_string() {return 'Europe/Paris';}
function wp_json_encode($v) {return json_encode($v);}
function wp_salt($v) {return 'test-not-production';}
function wpcf7_superglobal_post($name){return $_POST[$name] ?? null;}
function wp_generate_password($n,$a,$b) {return str_repeat('x',$n);}
function shortcode_parse_atts($v) {preg_match('/id\s*=\s*["\']?([a-z0-9]+)["\']?/i',$v,$m);return $m?array('id'=>$m[1]):array();}
$root = getenv('PLUGIN_ROOT') ?: dirname(__DIR__);
require $root.'/includes/class-parcs-ht-advent.php';
function check($condition,$name){if(!$condition){fwrite(STDERR,"FAIL $name\n");exit(1);}echo "OK $name\n";}
class TestTag {public $name='reglement',$type='acceptance',$content='Oui'; function has_option($option){return false;}}
class TestForm {
 public $formId=6744, $formHash='ab12cd3xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx', $acceptance=false, $fields=true;
 function id(){return $this->formId;}
 function hash($len=7){return substr($this->formHash,0,$len);}
 function prop($name){return '[text* prenom][text* nom][email* email]'.($this->acceptance?'[acceptance reglement]Oui[/acceptance]':'');}
 function scan_form_tags($cond=null){
  if($cond!==null)return $this->acceptance?array(new TestTag()):array();
  return $this->fields?array((object)array('name'=>'prenom','type'=>'text*'),(object)array('name'=>'nom','type'=>'text*'),(object)array('name'=>'email','type'=>'email*')):array();
 }
}
class TestSubmission {public $form,$consent=array(); function __construct($f){$this->form=$f;} function get_contact_form(){return $this->form;} function add_consent($name,$value){$this->consent[$name]=$value;}}
$c=array('campagne_id'=>'fds-test','parc_code'=>'fds','annee'=>'2026','statut_campagne'=>'active','grand_jeu_formulaire_shortcode'=>'[contact-form-7 id="6744"]','grand_jeu_date_ouverture'=>'2026-12-24','grand_jeu_heure_ouverture'=>'00:00','grand_jeu_date_fermeture'=>'2027-01-03','grand_jeu_heure_fermeture'=>'23:59');
$GLOBALS['opts']=array('settings'=>array('site_type'=>'fds'),'parcs_ht_advent'=>array('campaigns'=>array('fds-test'=>$c)));
Parcs_HT_Advent::set_preview_datetime('2026-12-24','12:00');
$f=new TestForm();$s=new TestSubmission($f);$call=function($a=false)use($s){return Parcs_HT_Advent::final_cf7_acceptance($a,$s);};
$method=new ReflectionMethod('Parcs_HT_Advent','authorization_token');$method->setAccessible(true);
$cookie='parcs_ht_advent_auth_'.substr(hash('sha256','fds-test'),0,16);
check($call()===false,'no authorization');
$_COOKIE[$cookie]=$method->invoke(null,'fds-test',time()+1800);
check($call()===true,'authorized exact form with no acceptance');
check($call(true)===true,'already accepted untouched');
$f->formId=123;check($call()===false,'unrelated form unchanged');$f->formId=6744;
$f->acceptance=true;check($call()===false,'explicit acceptance stays required when unchecked');$_POST['reglement']='1';check($call()===true,'checked actual acceptance allowed');check(($s->consent['reglement']??'')==='Oui','consent retained');$_POST['reglement']='0';check($call()===false,'unchecked or invalid consent remains rejected');unset($_POST['reglement']);$f->acceptance=false;
$f->fields=false;check($call()===false,'unrelated fields rejected');$f->fields=true;
$GLOBALS['opts']['settings']['site_type']='mds';check($call()===false,'MDS unaffected');$GLOBALS['opts']['settings']['site_type']='fds';
$GLOBALS['opts']['parcs_ht_advent']['campaigns']['fds-test']['grand_jeu_formulaire_shortcode']='[contact-form-7 id="ab12cd3"]';check($call()===true,'shortcode hash');
Parcs_HT_Advent::set_preview_datetime('2027-01-04','12:00');check($call()===false,'closed campaign unchanged');
Parcs_HT_Advent::set_preview_datetime('2026-12-24','12:00');
$_COOKIE[$cookie]=$method->invoke(null,'fds-test',time()-1);check($call()===false,'expired cookie unchanged');
