<?php
/**
 * Reports Admin Module
 */

if (!defined('ABSPATH')) {
    exit;
}

class Tailmed_Reports {
    
    /**
     * Render reports page
     */
    public static function render_page() {
        global $wpdb;
        
        // Get date range from query params or default to last 30 days
        $start_date = isset($_GET['start_date']) ? sanitize_text_field($_GET['start_date']) : date('Y-m-d', strtotime('-30 days'));
        $end_date = isset($_GET['end_date']) ? sanitize_text_field($_GET['end_date']) : date('Y-m-d');
        
        // Get statistics
        $stats = self::get_statistics($start_date, $end_date);
        
        ?>
        <div class="wrap">
            <h1><?php _e('Reports & Analytics', 'tailmed'); ?></h1>
            
            <!-- Date Range Filter -->
            <div class="tailmed-report-filters">
                <form method="get" action="">
                    <input type="hidden" name="page" value="tailmed-reports">
                    
                    <label for="start_date"><?php _e('From:', 'tailmed'); ?></label>
                    <input type="date" id="start_date" name="start_date" value="<?php echo esc_attr($start_date); ?>">
                    
                    <label for="end_date"><?php _e('To:', 'tailmed'); ?></label>
                    <input type="date" id="end_date" name="end_date" value="<?php echo esc_attr($end_date); ?>">
                    
                    <button type="submit" class="button"><?php _e('Apply', 'tailmed'); ?></button>
                    
                    <a href="<?php echo admin_url('admin.php?page=tailmed-reports&start_date=' . date('Y-m-d', strtotime('-7 days')) . '&end_date=' . date('Y-m-d')); ?>" class="button"><?php _e('Last 7 Days', 'tailmed'); ?></a>
                    <a href="<?php echo admin_url('admin.php?page=tailmed-reports&start_date=' . date('Y-m-d', strtotime('-30 days')) . '&end_date=' . date('Y-m-d')); ?>" class="button"><?php _e('Last 30 Days', 'tailmed'); ?></a>
                    <a href="<?php echo admin_url('admin.php?page=tailmed-reports&start_date=' . date('Y-m-01') . '&end_date=' . date('Y-m-t')); ?>" class="button"><?php _e('This Month', 'tailmed'); ?></a>
                </form>
            </div>
            
            <!-- Overview Statistics -->
            <div class="tailmed-report-overview">
                <h2><?php _e('Overview', 'tailmed'); ?></h2>
                
                <div class="tailmed-dashboard-stats">
                    <div class="tailmed-stat-box">
                        <h3><?php echo esc_html($stats['total_consultations']); ?></h3>
                        <p><?php _e('Total Consultations', 'tailmed'); ?></p>
                    </div>
                    
                    <div class="tailmed-stat-box">
                        <h3><?php echo esc_html($stats['completed_consultations']); ?></h3>
                        <p><?php _e('Completed', 'tailmed'); ?></p>
                    </div>
                    
                    <div class="tailmed-stat-box">
                        <h3><?php echo esc_html($stats['pending_consultations']); ?></h3>
                        <p><?php _e('Pending', 'tailmed'); ?></p>
                    </div>
                    
                    <div class="tailmed-stat-box">
                        <h3><?php echo get_option('tailmed_currency', 'GBP') . ' ' . number_format($stats['total_revenue'], 2); ?></h3>
                        <p><?php _e('Total Revenue', 'tailmed'); ?></p>
                    </div>
                    
                    <div class="tailmed-stat-box">
                        <h3><?php echo get_option('tailmed_currency', 'GBP') . ' ' . number_format($stats['average_booking_value'], 2); ?></h3>
                        <p><?php _e('Average Booking Value', 'tailmed'); ?></p>
                    </div>
                    
                    <div class="tailmed-stat-box">
                        <h3><?php echo esc_html($stats['discount_usage']); ?></h3>
                        <p><?php _e('Discounts Used', 'tailmed'); ?></p>
                    </div>
                </div>
            </div>
            
            <!-- Revenue by Fee Plan -->
            <div class="tailmed-report-section">
                <h2><?php _e('Revenue by Fee Plan', 'tailmed'); ?></h2>
                
                <?php
                $fee_plan_revenue = self::get_fee_plan_revenue($start_date, $end_date);
                if (!empty($fee_plan_revenue)) :
                ?>
                    <table class="wp-list-table widefat fixed striped">
                        <thead>
                            <tr>
                                <th><?php _e('Fee Plan', 'tailmed'); ?></th>
                                <th><?php _e('Bookings', 'tailmed'); ?></th>
                                <th><?php _e('Revenue', 'tailmed'); ?></th>
                                <th><?php _e('Avg. Value', 'tailmed'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($fee_plan_revenue as $plan) : ?>
                                <tr>
                                    <td><strong><?php echo esc_html($plan->plan_name); ?></strong></td>
                                    <td><?php echo esc_html($plan->booking_count); ?></td>
                                    <td><?php echo get_option('tailmed_currency', 'GBP') . ' ' . number_format($plan->total_revenue, 2); ?></td>
                                    <td><?php echo get_option('tailmed_currency', 'GBP') . ' ' . number_format($plan->avg_value, 2); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else : ?>
                    <p><?php _e('No data available for this period.', 'tailmed'); ?></p>
                <?php endif; ?>
            </div>
            
            <!-- Top Referring Doctors -->
            <div class="tailmed-report-section">
                <h2><?php _e('Top Referring Doctors', 'tailmed'); ?></h2>
                
                <?php
                $top_referrers = self::get_top_referrers($start_date, $end_date);
                if (!empty($top_referrers)) :
                ?>
                    <table class="wp-list-table widefat fixed striped">
                        <thead>
                            <tr>
                                <th><?php _e('Practice', 'tailmed'); ?></th>
                                <th><?php _e('Contact', 'tailmed'); ?></th>
                                <th><?php _e('Referrals', 'tailmed'); ?></th>
                                <th><?php _e('Revenue Generated', 'tailmed'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($top_referrers as $referrer) : ?>
                                <tr>
                                    <td><strong><?php echo esc_html($referrer->practice_name); ?></strong></td>
                                    <td><?php echo esc_html($referrer->contact_name); ?></td>
                                    <td><?php echo esc_html($referrer->referral_count); ?></td>
                                    <td><?php echo get_option('tailmed_currency', 'GBP') . ' ' . number_format($referrer->total_revenue, 2); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else : ?>
                    <p><?php _e('No referral data available for this period.', 'tailmed'); ?></p>
                <?php endif; ?>
            </div>
            
            <!-- Discount Code Performance -->
            <div class="tailmed-report-section">
                <h2><?php _e('Discount Code Performance', 'tailmed'); ?></h2>
                
                <?php
                $discount_performance = self::get_discount_performance($start_date, $end_date);
                if (!empty($discount_performance)) :
                ?>
                    <table class="wp-list-table widefat fixed striped">
                        <thead>
                            <tr>
                                <th><?php _e('Code', 'tailmed'); ?></th>
                                <th><?php _e('Uses', 'tailmed'); ?></th>
                                <th><?php _e('Total Discount', 'tailmed'); ?></th>
                                <th><?php _e('Revenue Impact', 'tailmed'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($discount_performance as $discount) : ?>
                                <tr>
                                    <td><strong><?php echo esc_html($discount->discount_code); ?></strong></td>
                                    <td><?php echo esc_html($discount->usage_count); ?></td>
                                    <td><?php echo get_option('tailmed_currency', 'GBP') . ' ' . number_format($discount->total_discount, 2); ?></td>
                                    <td><?php echo get_option('tailmed_currency', 'GBP') . ' ' . number_format($discount->revenue_generated, 2); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else : ?>
                    <p><?php _e('No discount usage data for this period.', 'tailmed'); ?></p>
                <?php endif; ?>
            </div>
            
            <!-- Payment Status Breakdown -->
            <div class="tailmed-report-section">
                <h2><?php _e('Payment Status', 'tailmed'); ?></h2>
                
                <?php
                $payment_status = self::get_payment_status($start_date, $end_date);
                if (!empty($payment_status)) :
                ?>
                    <table class="wp-list-table widefat fixed striped">
                        <thead>
                            <tr>
                                <th><?php _e('Status', 'tailmed'); ?></th>
                                <th><?php _e('Count', 'tailmed'); ?></th>
                                <th><?php _e('Amount', 'tailmed'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($payment_status as $status) : ?>
                                <tr>
                                    <td><strong><?php echo esc_html(ucfirst($status->payment_status)); ?></strong></td>
                                    <td><?php echo esc_html($status->count); ?></td>
                                    <td><?php echo get_option('tailmed_currency', 'GBP') . ' ' . number_format($status->total_amount, 2); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else : ?>
                    <p><?php _e('No payment data available.', 'tailmed'); ?></p>
                <?php endif; ?>
            </div>
            
            <!-- Export Options -->
            <div class="tailmed-report-section">
                <h2><?php _e('Export Data', 'tailmed'); ?></h2>
                <p>
                    <a href="<?php echo admin_url('admin.php?page=tailmed-reports&action=export&format=csv&start_date=' . $start_date . '&end_date=' . $end_date . '&_wpnonce=' . wp_create_nonce('tailmed_export')); ?>" class="button button-primary">
                        <?php _e('Export to CSV', 'tailmed'); ?>
                    </a>
                </p>
            </div>
        </div>
        
        <style>
        .tailmed-report-filters {
            background: #fff;
            padding: 20px;
            margin: 20px 0;
            border: 1px solid #ccd0d4;
            border-radius: 4px;
        }
        
        .tailmed-report-filters form {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .tailmed-report-filters label {
            font-weight: 500;
        }
        
        .tailmed-report-overview,
        .tailmed-report-section {
            background: #fff;
            padding: 20px;
            margin: 20px 0;
            border: 1px solid #ccd0d4;
            border-radius: 4px;
        }
        
        .tailmed-report-section h2 {
            margin-top: 0;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 10px;
        }
        </style>
        <?php
        
        // Handle export
        if (isset($_GET['action']) && $_GET['action'] === 'export') {
            check_admin_referer('tailmed_export');
            self::export_data($start_date, $end_date);
        }
    }
    
    /**
     * Get overall statistics
     */
    private static function get_statistics($start_date, $end_date) {
        global $wpdb;
        
        $stats = array();
        
        // Total consultations
        $stats['total_consultations'] = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM {$wpdb->prefix}tailmed_consultations 
            WHERE DATE(created_at) BETWEEN %s AND %s",
            $start_date, $end_date
        ));
        
        // Completed consultations
        $stats['completed_consultations'] = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM {$wpdb->prefix}tailmed_consultations 
            WHERE DATE(created_at) BETWEEN %s AND %s AND status = 'completed'",
            $start_date, $end_date
        ));
        
        // Pending consultations
        $stats['pending_consultations'] = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM {$wpdb->prefix}tailmed_consultations 
            WHERE DATE(created_at) BETWEEN %s AND %s AND status = 'pending'",
            $start_date, $end_date
        ));
        
        // Total revenue
        $stats['total_revenue'] = $wpdb->get_var($wpdb->prepare(
            "SELECT COALESCE(SUM(final_amount), 0) FROM {$wpdb->prefix}tailmed_consultations 
            WHERE DATE(created_at) BETWEEN %s AND %s AND payment_status = 'completed'",
            $start_date, $end_date
        ));
        
        // Average booking value
        $stats['average_booking_value'] = $wpdb->get_var($wpdb->prepare(
            "SELECT COALESCE(AVG(final_amount), 0) FROM {$wpdb->prefix}tailmed_consultations 
            WHERE DATE(created_at) BETWEEN %s AND %s AND payment_status = 'completed'",
            $start_date, $end_date
        ));
        
        // Discount usage
        $stats['discount_usage'] = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM {$wpdb->prefix}tailmed_consultations 
            WHERE DATE(created_at) BETWEEN %s AND %s AND discount_code IS NOT NULL AND discount_code != ''",
            $start_date, $end_date
        ));
        
        return $stats;
    }
    
    /**
     * Get revenue by fee plan
     */
    private static function get_fee_plan_revenue($start_date, $end_date) {
        global $wpdb;
        
        return $wpdb->get_results($wpdb->prepare(
            "SELECT 
                f.name as plan_name,
                COUNT(c.id) as booking_count,
                SUM(c.final_amount) as total_revenue,
                AVG(c.final_amount) as avg_value
            FROM {$wpdb->prefix}tailmed_consultations c
            LEFT JOIN {$wpdb->prefix}tailmed_fee_plans f ON c.fee_plan_id = f.id
            WHERE DATE(c.created_at) BETWEEN %s AND %s AND c.payment_status = 'completed'
            GROUP BY c.fee_plan_id
            ORDER BY total_revenue DESC",
            $start_date, $end_date
        ));
    }
    
    /**
     * Get top referring doctors
     */
    private static function get_top_referrers($start_date, $end_date) {
        global $wpdb;
        
        return $wpdb->get_results($wpdb->prepare(
            "SELECT 
                d.practice_name,
                d.contact_name,
                COUNT(c.id) as referral_count,
                SUM(c.final_amount) as total_revenue
            FROM {$wpdb->prefix}tailmed_consultations c
            LEFT JOIN {$wpdb->prefix}tailmed_doctors d ON c.referring_doctor_id = d.id
            WHERE DATE(c.created_at) BETWEEN %s AND %s 
                AND c.referring_doctor_id IS NOT NULL
                AND c.payment_status = 'completed'
            GROUP BY c.referring_doctor_id
            ORDER BY referral_count DESC
            LIMIT 10",
            $start_date, $end_date
        ));
    }
    
    /**
     * Get discount code performance
     */
    private static function get_discount_performance($start_date, $end_date) {
        global $wpdb;
        
        return $wpdb->get_results($wpdb->prepare(
            "SELECT 
                discount_code,
                COUNT(*) as usage_count,
                SUM(discount_amount) as total_discount,
                SUM(final_amount) as revenue_generated
            FROM {$wpdb->prefix}tailmed_consultations
            WHERE DATE(created_at) BETWEEN %s AND %s 
                AND discount_code IS NOT NULL 
                AND discount_code != ''
                AND payment_status = 'completed'
            GROUP BY discount_code
            ORDER BY usage_count DESC",
            $start_date, $end_date
        ));
    }
    
    /**
     * Get payment status breakdown
     */
    private static function get_payment_status($start_date, $end_date) {
        global $wpdb;
        
        return $wpdb->get_results($wpdb->prepare(
            "SELECT 
                payment_status,
                COUNT(*) as count,
                SUM(final_amount) as total_amount
            FROM {$wpdb->prefix}tailmed_consultations
            WHERE DATE(created_at) BETWEEN %s AND %s
            GROUP BY payment_status
            ORDER BY count DESC",
            $start_date, $end_date
        ));
    }
    
    /**
     * Export data to CSV
     */
    private static function export_data($start_date, $end_date) {
        global $wpdb;
        
        $consultations = $wpdb->get_results($wpdb->prepare(
            "SELECT 
                c.*,
                f.name as fee_plan_name,
                d.practice_name
            FROM {$wpdb->prefix}tailmed_consultations c
            LEFT JOIN {$wpdb->prefix}tailmed_fee_plans f ON c.fee_plan_id = f.id
            LEFT JOIN {$wpdb->prefix}tailmed_doctors d ON c.referring_doctor_id = d.id
            WHERE DATE(c.created_at) BETWEEN %s AND %s
            ORDER BY c.created_at DESC",
            $start_date, $end_date
        ), ARRAY_A);
        
        if (empty($consultations)) {
            wp_die(__('No data to export', 'tailmed'));
        }
        
        // Set headers for CSV download
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=tailmed-report-' . $start_date . '-to-' . $end_date . '.csv');
        
        $output = fopen('php://output', 'w');
        
        // Add BOM for Excel UTF-8 support
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Headers
        fputcsv($output, array_keys($consultations[0]));
        
        // Data
        foreach ($consultations as $row) {
            fputcsv($output, $row);
        }
        
        fclose($output);
        exit;
    }
}
