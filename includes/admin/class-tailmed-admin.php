<?php
/**
 * Admin Core Class
 */

if (!defined('ABSPATH')) {
    exit;
}

class Tailmed_Admin {
    
    private static $instance = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_init', array($this, 'register_settings'));
    }
    
    /**
     * Add admin menu pages
     */
    public function add_admin_menu() {
        // Main menu
        add_menu_page(
            __('Tailmed', 'tailmed'),
            __('Tailmed', 'tailmed'),
            'manage_options',
            'tailmed',
            array($this, 'dashboard_page'),
            'dashicons-video-alt3',
            30
        );
        
        // Dashboard (rename first submenu)
        add_submenu_page(
            'tailmed',
            __('Dashboard', 'tailmed'),
            __('Dashboard', 'tailmed'),
            'manage_options',
            'tailmed',
            array($this, 'dashboard_page')
        );
        
        // Fee Plans
        add_submenu_page(
            'tailmed',
            __('Fee Plans', 'tailmed'),
            __('Fee Plans', 'tailmed'),
            'manage_options',
            'tailmed-fee-plans',
            array('Tailmed_Fee_Plans', 'render_page')
        );
        
        // Referring Doctors
        add_submenu_page(
            'tailmed',
            __('Referring Doctors', 'tailmed'),
            __('Referring Doctors', 'tailmed'),
            'manage_options',
            'tailmed-doctors',
            array('Tailmed_Doctors', 'render_page')
        );
        
        // Consultations
        add_submenu_page(
            'tailmed',
            __('Consultations', 'tailmed'),
            __('Consultations', 'tailmed'),
            'manage_options',
            'tailmed-consultations',
            array($this, 'consultations_page')
        );
        
        // Discount Codes
        add_submenu_page(
            'tailmed',
            __('Discount Codes', 'tailmed'),
            __('Discount Codes', 'tailmed'),
            'manage_options',
            'tailmed-discounts',
            array('Tailmed_Discounts', 'render_page')
        );
        
        // Reports
        add_submenu_page(
            'tailmed',
            __('Reports', 'tailmed'),
            __('Reports', 'tailmed'),
            'manage_options',
            'tailmed-reports',
            array('Tailmed_Reports', 'render_page')
        );
        
        // Settings
        add_submenu_page(
            'tailmed',
            __('Settings', 'tailmed'),
            __('Settings', 'tailmed'),
            'manage_options',
            'tailmed-settings',
            array('Tailmed_Settings', 'render_page')
        );
    }
    
    /**
     * Register settings
     */
    public function register_settings() {
        // Settings will be registered by individual modules
    }
    
    /**
     * Dashboard page
     */
    public function dashboard_page() {
        global $wpdb;
        
        // Get statistics
        $total_consultations = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}tailmed_consultations");
        $pending_consultations = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}tailmed_consultations WHERE status = 'pending'");
        $total_revenue = $wpdb->get_var("SELECT SUM(final_amount) FROM {$wpdb->prefix}tailmed_consultations WHERE payment_status = 'completed'");
        $active_fee_plans = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}tailmed_fee_plans WHERE is_active = 1");
        
        ?>
        <div class="wrap">
            <h1><?php _e('Tailmed Dashboard', 'tailmed'); ?></h1>
            
            <div class="tailmed-dashboard-stats">
                <div class="tailmed-stat-box">
                    <h3><?php echo esc_html($total_consultations); ?></h3>
                    <p><?php _e('Total Consultations', 'tailmed'); ?></p>
                </div>
                
                <div class="tailmed-stat-box">
                    <h3><?php echo esc_html($pending_consultations); ?></h3>
                    <p><?php _e('Pending Consultations', 'tailmed'); ?></p>
                </div>
                
                <div class="tailmed-stat-box">
                    <h3><?php echo get_option('tailmed_currency', 'GBP') . ' ' . number_format($total_revenue, 2); ?></h3>
                    <p><?php _e('Total Revenue', 'tailmed'); ?></p>
                </div>
                
                <div class="tailmed-stat-box">
                    <h3><?php echo esc_html($active_fee_plans); ?></h3>
                    <p><?php _e('Active Fee Plans', 'tailmed'); ?></p>
                </div>
            </div>
            
            <div class="tailmed-dashboard-quick-links">
                <h2><?php _e('Quick Links', 'tailmed'); ?></h2>
                <ul>
                    <li><a href="<?php echo admin_url('admin.php?page=tailmed-fee-plans'); ?>"><?php _e('Manage Fee Plans', 'tailmed'); ?></a></li>
                    <li><a href="<?php echo admin_url('admin.php?page=tailmed-doctors'); ?>"><?php _e('Manage Referring Doctors', 'tailmed'); ?></a></li>
                    <li><a href="<?php echo admin_url('admin.php?page=tailmed-discounts'); ?>"><?php _e('Manage Discount Codes', 'tailmed'); ?></a></li>
                    <li><a href="<?php echo admin_url('admin.php?page=tailmed-settings'); ?>"><?php _e('Configure Settings', 'tailmed'); ?></a></li>
                </ul>
            </div>
        </div>
        <?php
    }
    
    /**
     * Consultations page
     */
    public function consultations_page() {
        global $wpdb;
        
        $consultations = $wpdb->get_results("
            SELECT c.*, f.name as fee_plan_name, d.practice_name 
            FROM {$wpdb->prefix}tailmed_consultations c
            LEFT JOIN {$wpdb->prefix}tailmed_fee_plans f ON c.fee_plan_id = f.id
            LEFT JOIN {$wpdb->prefix}tailmed_doctors d ON c.referring_doctor_id = d.id
            ORDER BY c.scheduled_datetime DESC
            LIMIT 50
        ");
        
        ?>
        <div class="wrap">
            <h1><?php _e('Consultations', 'tailmed'); ?></h1>
            
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th><?php _e('Reference', 'tailmed'); ?></th>
                        <th><?php _e('Client', 'tailmed'); ?></th>
                        <th><?php _e('Pet', 'tailmed'); ?></th>
                        <th><?php _e('Fee Plan', 'tailmed'); ?></th>
                        <th><?php _e('Scheduled', 'tailmed'); ?></th>
                        <th><?php _e('Amount', 'tailmed'); ?></th>
                        <th><?php _e('Status', 'tailmed'); ?></th>
                        <th><?php _e('Payment', 'tailmed'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($consultations)) : ?>
                        <tr>
                            <td colspan="8"><?php _e('No consultations found.', 'tailmed'); ?></td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($consultations as $consultation) : ?>
                            <tr>
                                <td><strong><?php echo esc_html($consultation->booking_reference); ?></strong></td>
                                <td><?php echo esc_html($consultation->client_name); ?><br><small><?php echo esc_html($consultation->client_email); ?></small></td>
                                <td><?php echo esc_html($consultation->pet_name); ?><br><small><?php echo esc_html($consultation->pet_species); ?></small></td>
                                <td><?php echo esc_html($consultation->fee_plan_name); ?></td>
                                <td><?php echo date_i18n(get_option('date_format') . ' ' . get_option('time_format'), strtotime($consultation->scheduled_datetime)); ?></td>
                                <td><?php echo get_option('tailmed_currency', 'GBP') . ' ' . number_format($consultation->final_amount, 2); ?></td>
                                <td><span class="tailmed-status-<?php echo esc_attr($consultation->status); ?>"><?php echo esc_html(ucfirst($consultation->status)); ?></span></td>
                                <td><span class="tailmed-payment-<?php echo esc_attr($consultation->payment_status); ?>"><?php echo esc_html(ucfirst($consultation->payment_status)); ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php
    }
}
