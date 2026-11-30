<?php
/** SessiVue migration from pre-release predecessor options. */
declare(strict_types=1);
define('ABSPATH', __DIR__ . '/../');
define('HOUR_IN_SECONDS', 3600);
$GLOBALS['sessivue_options'] = [
 'session_radar_settings' => ['viewer_roles'=>['editor'],'inactive_minutes'=>10,'refresh_seconds'=>120,'show_ip'=>0,'activity_enabled'=>1],
 'amino_orbit_settings' => ['viewer_roles'=>[],'inactive_minutes'=>30,'refresh_seconds'=>60,'show_ip'=>0,'activity_enabled'=>0],
];
$GLOBALS['sessivue_scheduled'] = [];
function get_option($key, $default=false) { return $GLOBALS['sessivue_options'][$key] ?? $default; }
function update_option($key,$value,$autoload=null): bool { $GLOBALS['sessivue_options'][$key]=$value; return true; }
function wp_next_scheduled($hook) { return $GLOBALS['sessivue_scheduled'][$hook] ?? false; }
function wp_schedule_event($time,$recurrence,$hook): bool { $GLOBALS['sessivue_scheduled'][$hook]=$time; return true; }
function sessivue_check(bool $ok,string $msg): void { if (!$ok) { fwrite(STDERR,"FAIL: $msg\n"); exit(1); } echo "PASS: $msg\n"; }
require __DIR__ . '/../includes/class-sessivue.php';
SessiVue_Plugin::activate();
sessivue_check(get_option('sessivue_settings') === get_option('session_radar_settings'),
 'Newest predecessor settings take priority, preserving activity opt-in');
sessivue_check(isset($GLOBALS['sessivue_scheduled']['sessivue_daily_cleanup']),
 'Only SessiVue cleanup is scheduled');
sessivue_check(!isset($GLOBALS['sessivue_scheduled']['session_radar_daily_cleanup']),
 'Legacy cleanup hook remains separate');
unset($GLOBALS['sessivue_options']['session_radar_settings'],$GLOBALS['sessivue_options']['amino_orbit_settings']);
sessivue_check(get_option('sessivue_settings')['inactive_minutes'] === 10,
 'SessiVue settings survive uninstall of old plugins');
$GLOBALS['sessivue_options']['session_radar_settings']=['inactive_minutes'=>30];
SessiVue_Plugin::activate();
sessivue_check(get_option('sessivue_settings')['inactive_minutes'] === 10,
 'Subsequent activation never overwrites new settings');
unset($GLOBALS['sessivue_options']['sessivue_settings'],$GLOBALS['sessivue_options']['session_radar_settings']);
$GLOBALS['sessivue_options']['amino_orbit_settings']=['activity_enabled'=>0,'inactive_minutes'=>15];
SessiVue_Plugin::activate();
sessivue_check(get_option('sessivue_settings') === get_option('amino_orbit_settings'),
 'Amino SessiVue fallback import is isolated');
echo "PASS: SessiVue option migration\n";
