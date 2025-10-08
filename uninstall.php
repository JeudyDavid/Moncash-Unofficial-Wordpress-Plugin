<?php

/**
 * Fired when the plugin is uninstalled.
 *
 * @link       https://davidjeudy.me/
 * @since      2.0.0
 *
 * @package    MonCash_WooCommerce
 */

// If uninstall not called from WordPress, then exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Remove plugin options
delete_option('woocommerce_moncash_settings');

// Remove any transients
delete_transient('moncash_api_status');

// Clean up any custom tables if they exist
global $wpdb;

$table_name = $wpdb->prefix . 'mc_button_config';
$wpdb->query("DROP TABLE IF EXISTS {$table_name}");

// Clear any cached data
wp_cache_flush();