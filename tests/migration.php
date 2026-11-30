<?php
/**
 * Isolated SessiVue activation and settings-retention regression.
 * No WordPress database or installed site is modified.
 */
declare(strict_types=1);
define( 'ABSPATH', __DIR__ . '/../' );
define( 'HOUR_IN_SECONDS', 3600 );

$GLOBALS['sessivue_options'] = array(
    'sessivue_settings' => array(
        'viewer_roles' => array( 'editor' ),
        'inactive_minutes' => 10,
        'refresh_seconds' => 30,
        'show_ip' => 0,
        'activity_enabled' => 1,
    ),
);
$GLOBALS['sessivue_scheduled'] = array();
$GLOBALS['sessivue_scheduled_count'] = 0;
function get_option( $name, $default = false ) {
    return $GLOBALS['sessivue_options'][ $name ] ?? $default;
}
function update_option( $name, $value, $autoload = null ): bool {
    $GLOBALS['sessivue_options'][ $name ] = $value;
    return true;
}
function wp_next_scheduled( $hook ) {
    return $GLOBALS['sessivue_scheduled'][ $hook ] ?? false;
}
function wp_schedule_event( $time, $recurrence, $hook ): bool {
    $GLOBALS['sessivue_scheduled'][ $hook ] = $time;
    ++$GLOBALS['sessivue_scheduled_count'];
    return true;
}
function sessivue_check( bool $passed, string $description ): void {
    if ( ! $passed ) {
        fwrite( STDERR, "FAIL: $description\n" );
        exit( 1 );
    }
    echo "PASS: $description\n";
}
require __DIR__ . '/../includes/class-sessivue.php';

$existing = get_option( 'sessivue_settings' );
SessiVue_Plugin::activate();
sessivue_check( get_option( 'sessivue_settings' ) === $existing,
    'Activation preserves all SessiVue settings, including explicit activity opt-in' );
sessivue_check( isset( $GLOBALS['sessivue_scheduled']['sessivue_daily_cleanup'] ),
    'SessiVue schedules only its own daily cleanup hook' );

SessiVue_Plugin::activate();
sessivue_check( $GLOBALS['sessivue_scheduled_count'] === 1,
    'Repeated activation does not duplicate scheduled cleanup' );
sessivue_check( get_option( 'sessivue_settings' ) === $existing,
    'Repeated activation never overwrites existing settings' );

unset( $GLOBALS['sessivue_options']['sessivue_settings'] );
SessiVue_Plugin::activate();
sessivue_check( false === get_option( 'sessivue_settings', false ),
    'Clean activation leaves default-off settings owned by SessiVue' );

echo "SessiVue activation and settings-retention checks passed.\n";
