<?php
/**
 * Plugin Name: Tailmed
 * Plugin URI: https://tailmed.com
 * Description: Telemedicine platform for UK/EU veterinary surgeons with booking, payments, and compliance features
 * Version: 0.4.0
 * Author: Tailmed
 * Author URI: https://tailmed.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: tailmed
 * Domain Path: /languages
 * Requires at least: 5.8
 * Requires PHP: 7.4
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('TAILMED_VERSION', '0.4.0');
define('TAILMED_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('TAILMED_PLUGIN_URL', plugin_dir_url(__FILE__));
define('TAILMED_PLUGIN_BASENAME', plugin_basename(__FILE__));

/**
 * Main Tailmed Plugin Class
 */
class Tailmed_Plugin {
    
    /**
     * Single instance of the class
     */
    private static $instance = null;
    
    /**
     * Get single instance
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Constructor
     */
    private function __construct() {
        $this->load_dependencies();
        $this->init_hooks();
    }
    
    /**
     * Load required dependencies
     */
    private function load_dependencies() {
        // Database
        require_once TAILMED_PLUGIN_DIR . 'includes/class-tailmed-database.php';
        
        // Admin
        require_once TAILMED_PLUGIN_DIR . 'includes/admin/class-tailmed-admin.php';
        require_once TAILMED_PLUGIN_DIR . 'includes/admin/class-tailmed-fee-plans.php';
        require_once TAILMED_PLUGIN_DIR . 'includes/admin/class-tailmed-doctors.php';
        require_once TAILMED_PLUGIN_DIR . 'includes/admin/class-tailmed-discounts.php';
        require_once TAILMED_PLUGIN_DIR . 'includes/admin/class-tailmed-settings.php';
        require_once TAILMED_PLUGIN_DIR . 'includes/admin/class-tailmed-reports.php';
        
        // Public
        require_once TAILMED_PLUGIN_DIR . 'includes/public/class-tailmed-shortcode.php';
        
        // API
        require_once TAILMED_PLUGIN_DIR . 'includes/api/class-tailmed-rest-api.php';
        
        // Payment Gateways
        require_once TAILMED_PLUGIN_DIR . 'includes/payments/class-tailmed-payment-gateway.php';
        require_once TAILMED_PLUGIN_DIR . 'includes/payments/class-tailmed-stripe.php';
        require_once TAILMED_PLUGIN_DIR . 'includes/payments/class-tailmed-paypal.php';
    }
    
    /**
     * Initialize WordPress hooks
     */
    private function init_hooks() {
        // Activation/Deactivation
        register_activation_hook(__FILE__, array($this, 'activate'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));
        
        // Initialize components
        add_action('plugins_loaded', array($this, 'init'));
        
        // Load text domain
        add_action('init', array($this, 'load_textdomain'));
        
        // Enqueue scripts and styles
        add_action('wp_enqueue_scripts', array($this, 'enqueue_public_assets'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));
    }
    
    /**
     * Plugin activation
     */
    public function activate() {
        // Create database tables
        Tailmed_Database::create_tables();
        
        // Set default options
        $this->set_default_options();
        
        // Flush rewrite rules
        flush_rewrite_rules();
    }
    
    /**
     * Plugin deactivation
     */
    public function deactivate() {
        // Flush rewrite rules
        flush_rewrite_rules();
    }
    
    /**
     * Initialize plugin components
     */
    public function init() {
        // Initialize admin
        if (is_admin()) {
            Tailmed_Admin::get_instance();
        }
        
        // Initialize shortcode
        Tailmed_Shortcode::get_instance();
        
        // Initialize REST API
        Tailmed_REST_API::get_instance();
        
        // Initialize payment gateways
        Tailmed_Stripe::get_instance();
        Tailmed_PayPal::get_instance();
    }
    
    /**
     * Load plugin text domain
     */
    public function load_textdomain() {
        load_plugin_textdomain('tailmed', false, dirname(TAILMED_PLUGIN_BASENAME) . '/languages');
    }
    
    /**
     * Enqueue public assets
     */
    public function enqueue_public_assets() {
        wp_enqueue_style(
            'tailmed-public',
            TAILMED_PLUGIN_URL . 'assets/css/public.css',
            array(),
            TAILMED_VERSION
        );
        
        wp_enqueue_script(
            'tailmed-public',
            TAILMED_PLUGIN_URL . 'assets/js/public.js',
            array('jquery'),
            TAILMED_VERSION,
            true
        );
        
        // Localize script
        wp_localize_script('tailmed-public', 'tailmedData', array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'restUrl' => rest_url('tailmed/v1'),
            'nonce' => wp_create_nonce('tailmed_nonce'),
            'currency' => get_option('tailmed_currency', 'GBP'),
            'currencySymbol' => $this->get_currency_symbol()
        ));
    }
    
    /**
     * Enqueue admin assets
     */
    public function enqueue_admin_assets($hook) {
        // Only load on Tailmed admin pages
        if (strpos($hook, 'tailmed') === false) {
            return;
        }
        
        wp_enqueue_style(
            'tailmed-admin',
            TAILMED_PLUGIN_URL . 'assets/css/admin.css',
            array(),
            TAILMED_VERSION
        );
        
        wp_enqueue_script(
            'tailmed-admin',
            TAILMED_PLUGIN_URL . 'assets/js/admin.js',
            array('jquery', 'wp-color-picker'),
            TAILMED_VERSION,
            true
        );
        
        wp_enqueue_style('wp-color-picker');
    }
    
    /**
     * Set default options
     */
    private function set_default_options() {
        $defaults = array(
            'tailmed_currency' => 'GBP',
            'tailmed_timezone' => 'Europe/London',
            'tailmed_booking_buffer' => 15,
            'tailmed_max_advance_days' => 30,
            'tailmed_enable_discounts' => 'yes',
            'tailmed_require_referrer' => 'no',
            'tailmed_terms_page' => '',
            'tailmed_privacy_page' => '',
            'tailmed_rcvs_compliance' => 'yes'
        );
        
        foreach ($defaults as $key => $value) {
            if (get_option($key) === false) {
                add_option($key, $value);
            }
        }
    }
    
    /**
     * Get currency symbol
     */
    private function get_currency_symbol() {
        $currency = get_option('tailmed_currency', 'GBP');
        $symbols = array(
            'GBP' => '£',
            'EUR' => '€',
            'USD' => '$'
        );
        return isset($symbols[$currency]) ? $symbols[$currency] : $currency;
    }
}

/**
 * Initialize the plugin
 */
function tailmed_init() {
    return Tailmed_Plugin::get_instance();
}

// Start the plugin
tailmed_init();
