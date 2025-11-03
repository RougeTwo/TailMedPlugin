<?php
/**
 * Uninstall script
 */

// Exit if accessed directly or not uninstalling
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// Load database class
require_once plugin_dir_path(__FILE__) . 'includes/class-tailmed-database.php';

// Drop all tables
Tailmed_Database::drop_tables();

// Delete all options
$options = array(
    'tailmed_currency',
    'tailmed_timezone',
    'tailmed_booking_buffer',
    'tailmed_max_advance_days',
    'tailmed_enable_discounts',
    'tailmed_require_referrer',
    'tailmed_terms_page',
    'tailmed_privacy_page',
    'tailmed_rcvs_compliance',
    'tailmed_stripe_public_key',
    'tailmed_stripe_secret_key',
    'tailmed_paypal_client_id',
    'tailmed_paypal_secret',
    'tailmed_db_version'
);

foreach ($options as $option) {
    delete_option($option);
}
