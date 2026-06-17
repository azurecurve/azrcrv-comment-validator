<?php

/**
 * Declare the Namespace.
 */
namespace azurecurve\CommentValidator;

// Check that code was called from ClassicPress with uninstallation constant declared
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Options to remove
$options = array(
	'azrcrv-cv',
	'azrcrv-cv-weights',
	'azrcrv-cv-thresholds',
);

global $wpdb;

foreach ( $options as $option ) {
	delete_option( $option );
}
// Drop IP reputation table
$table = $wpdb->prefix . 'azrcrv_cv_ip_rep';
$wpdb->query( "DROP TABLE IF EXISTS {$table}" ); // phpcs:ignore
// Clear scheduled cron
wp_clear_scheduled_hook( 'azrcrv_cv_decay_ip_rep' );


