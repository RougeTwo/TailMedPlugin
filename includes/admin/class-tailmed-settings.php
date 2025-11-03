<?php
/**
 * Settings Admin Module
 */

if (!defined('ABSPATH')) {
    exit;
}

class Tailmed_Settings {
    
    /**
     * Render settings page
     */
    public static function render_page() {
        // Handle form submission
        if (isset($_POST['tailmed_settings_submit'])) {
            check_admin_referer('tailmed_settings_action', 'tailmed_settings_nonce');
            self::save_settings();
        }
        
        // Get current settings
        $settings = array(
            'currency' => get_option('tailmed_currency', 'GBP'),
            'timezone' => get_option('tailmed_timezone', 'Europe/London'),
            'booking_buffer' => get_option('tailmed_booking_buffer', 15),
            'max_advance_days' => get_option('tailmed_max_advance_days', 30),
            'enable_discounts' => get_option('tailmed_enable_discounts', 'yes'),
            'require_referrer' => get_option('tailmed_require_referrer', 'no'),
            'terms_page' => get_option('tailmed_terms_page', ''),
            'privacy_page' => get_option('tailmed_privacy_page', ''),
            'rcvs_compliance' => get_option('tailmed_rcvs_compliance', 'yes'),
            'stripe_public_key' => get_option('tailmed_stripe_public_key', ''),
            'stripe_secret_key' => get_option('tailmed_stripe_secret_key', ''),
            'paypal_client_id' => get_option('tailmed_paypal_client_id', ''),
            'paypal_secret' => get_option('tailmed_paypal_secret', ''),
            'paypal_mode' => get_option('tailmed_paypal_mode', 'sandbox')
        );
        
        ?>
        <div class="wrap">
            <h1><?php _e('Tailmed Settings', 'tailmed'); ?></h1>
            
            <form method="post" action="">
                <?php wp_nonce_field('tailmed_settings_action', 'tailmed_settings_nonce'); ?>
                
                <h2 class="nav-tab-wrapper">
                    <a href="#general" class="nav-tab nav-tab-active"><?php _e('General', 'tailmed'); ?></a>
                    <a href="#payments" class="nav-tab"><?php _e('Payments', 'tailmed'); ?></a>
                    <a href="#compliance" class="nav-tab"><?php _e('Compliance', 'tailmed'); ?></a>
                </h2>
                
                <!-- General Settings -->
                <div id="general" class="tailmed-settings-tab">
                    <table class="form-table">
                        <tr>
                            <th scope="row">
                                <label for="currency"><?php _e('Currency', 'tailmed'); ?></label>
                            </th>
                            <td>
                                <select id="currency" name="currency">
                                    <option value="GBP" <?php selected($settings['currency'], 'GBP'); ?>>GBP (£)</option>
                                    <option value="EUR" <?php selected($settings['currency'], 'EUR'); ?>>EUR (€)</option>
                                    <option value="USD" <?php selected($settings['currency'], 'USD'); ?>>USD ($)</option>
                                </select>
                            </td>
                        </tr>
                        
                        <tr>
                            <th scope="row">
                                <label for="timezone"><?php _e('Timezone', 'tailmed'); ?></label>
                            </th>
                            <td>
                                <select id="timezone" name="timezone">
                                    <option value="Europe/London" <?php selected($settings['timezone'], 'Europe/London'); ?>>Europe/London</option>
                                    <option value="Europe/Paris" <?php selected($settings['timezone'], 'Europe/Paris'); ?>>Europe/Paris</option>
                                    <option value="Europe/Berlin" <?php selected($settings['timezone'], 'Europe/Berlin'); ?>>Europe/Berlin</option>
                                    <option value="Europe/Madrid" <?php selected($settings['timezone'], 'Europe/Madrid'); ?>>Europe/Madrid</option>
                                </select>
                            </td>
                        </tr>
                        
                        <tr>
                            <th scope="row">
                                <label for="booking_buffer"><?php _e('Booking Buffer (minutes)', 'tailmed'); ?></label>
                            </th>
                            <td>
                                <input type="number" id="booking_buffer" name="booking_buffer" value="<?php echo esc_attr($settings['booking_buffer']); ?>" min="0" step="5">
                                <p class="description"><?php _e('Minimum time before a consultation can be booked', 'tailmed'); ?></p>
                            </td>
                        </tr>
                        
                        <tr>
                            <th scope="row">
                                <label for="max_advance_days"><?php _e('Maximum Advance Booking (days)', 'tailmed'); ?></label>
                            </th>
                            <td>
                                <input type="number" id="max_advance_days" name="max_advance_days" value="<?php echo esc_attr($settings['max_advance_days']); ?>" min="1">
                                <p class="description"><?php _e('How far in advance clients can book', 'tailmed'); ?></p>
                            </td>
                        </tr>
                        
                        <tr>
                            <th scope="row">
                                <label for="enable_discounts"><?php _e('Enable Discount Codes', 'tailmed'); ?></label>
                            </th>
                            <td>
                                <input type="checkbox" id="enable_discounts" name="enable_discounts" value="yes" <?php checked($settings['enable_discounts'], 'yes'); ?>>
                                <label for="enable_discounts"><?php _e('Allow clients to use discount codes', 'tailmed'); ?></label>
                            </td>
                        </tr>
                        
                        <tr>
                            <th scope="row">
                                <label for="require_referrer"><?php _e('Require Referring Doctor', 'tailmed'); ?></label>
                            </th>
                            <td>
                                <input type="checkbox" id="require_referrer" name="require_referrer" value="yes" <?php checked($settings['require_referrer'], 'yes'); ?>>
                                <label for="require_referrer"><?php _e('Make referring doctor selection mandatory', 'tailmed'); ?></label>
                            </td>
                        </tr>
                    </table>
                </div>
                
                <!-- Payment Settings -->
                <div id="payments" class="tailmed-settings-tab" style="display: none;">
                    <h3><?php _e('Stripe Settings', 'tailmed'); ?></h3>
                    <table class="form-table">
                        <tr>
                            <th scope="row">
                                <label for="stripe_public_key"><?php _e('Stripe Publishable Key', 'tailmed'); ?></label>
                            </th>
                            <td>
                                <input type="text" id="stripe_public_key" name="stripe_public_key" value="<?php echo esc_attr($settings['stripe_public_key']); ?>" class="regular-text">
                            </td>
                        </tr>
                        
                        <tr>
                            <th scope="row">
                                <label for="stripe_secret_key"><?php _e('Stripe Secret Key', 'tailmed'); ?></label>
                            </th>
                            <td>
                                <input type="password" id="stripe_secret_key" name="stripe_secret_key" value="<?php echo esc_attr($settings['stripe_secret_key']); ?>" class="regular-text">
                            </td>
                        </tr>
                    </table>
                    
                    <h3><?php _e('PayPal Settings', 'tailmed'); ?></h3>
                    <table class="form-table">
                        <tr>
                            <th scope="row">
                                <label for="paypal_mode"><?php _e('PayPal Mode', 'tailmed'); ?></label>
                            </th>
                            <td>
                                <select id="paypal_mode" name="paypal_mode">
                                    <option value="sandbox" <?php selected($settings['paypal_mode'], 'sandbox'); ?>><?php _e('Sandbox (Testing)', 'tailmed'); ?></option>
                                    <option value="live" <?php selected($settings['paypal_mode'], 'live'); ?>><?php _e('Live (Production)', 'tailmed'); ?></option>
                                </select>
                            </td>
                        </tr>
                        
                        <tr>
                            <th scope="row">
                                <label for="paypal_client_id"><?php _e('PayPal Client ID', 'tailmed'); ?></label>
                            </th>
                            <td>
                                <input type="text" id="paypal_client_id" name="paypal_client_id" value="<?php echo esc_attr($settings['paypal_client_id']); ?>" class="regular-text">
                            </td>
                        </tr>
                        
                        <tr>
                            <th scope="row">
                                <label for="paypal_secret"><?php _e('PayPal Secret', 'tailmed'); ?></label>
                            </th>
                            <td>
                                <input type="password" id="paypal_secret" name="paypal_secret" value="<?php echo esc_attr($settings['paypal_secret']); ?>" class="regular-text">
                            </td>
                        </tr>
                    </table>
                </div>
                
                <!-- Compliance Settings -->
                <div id="compliance" class="tailmed-settings-tab" style="display: none;">
                    <table class="form-table">
                        <tr>
                            <th scope="row">
                                <label for="rcvs_compliance"><?php _e('RCVS Compliance Mode', 'tailmed'); ?></label>
                            </th>
                            <td>
                                <input type="checkbox" id="rcvs_compliance" name="rcvs_compliance" value="yes" <?php checked($settings['rcvs_compliance'], 'yes'); ?>>
                                <label for="rcvs_compliance"><?php _e('Enable RCVS compliance features', 'tailmed'); ?></label>
                                <p class="description"><?php _e('Ensures booking process follows RCVS telehealth guidelines', 'tailmed'); ?></p>
                            </td>
                        </tr>
                        
                        <tr>
                            <th scope="row">
                                <label for="terms_page"><?php _e('Terms & Conditions Page', 'tailmed'); ?></label>
                            </th>
                            <td>
                                <?php
                                wp_dropdown_pages(array(
                                    'name' => 'terms_page',
                                    'id' => 'terms_page',
                                    'selected' => $settings['terms_page'],
                                    'show_option_none' => __('Select a page', 'tailmed')
                                ));
                                ?>
                            </td>
                        </tr>
                        
                        <tr>
                            <th scope="row">
                                <label for="privacy_page"><?php _e('Privacy Policy Page', 'tailmed'); ?></label>
                            </th>
                            <td>
                                <?php
                                wp_dropdown_pages(array(
                                    'name' => 'privacy_page',
                                    'id' => 'privacy_page',
                                    'selected' => $settings['privacy_page'],
                                    'show_option_none' => __('Select a page', 'tailmed')
                                ));
                                ?>
                            </td>
                        </tr>
                    </table>
                </div>
                
                <p class="submit">
                    <input type="submit" name="tailmed_settings_submit" class="button button-primary" value="<?php _e('Save Settings', 'tailmed'); ?>">
                </p>
            </form>
        </div>
        
        <script>
        jQuery(document).ready(function($) {
            $('.nav-tab').on('click', function(e) {
                e.preventDefault();
                var target = $(this).attr('href');
                
                $('.nav-tab').removeClass('nav-tab-active');
                $(this).addClass('nav-tab-active');
                
                $('.tailmed-settings-tab').hide();
                $(target).show();
            });
        });
        </script>
        <?php
    }
    
    /**
     * Save settings
     */
    private static function save_settings() {
        $settings = array(
            'tailmed_currency' => sanitize_text_field($_POST['currency']),
            'tailmed_timezone' => sanitize_text_field($_POST['timezone']),
            'tailmed_booking_buffer' => intval($_POST['booking_buffer']),
            'tailmed_max_advance_days' => intval($_POST['max_advance_days']),
            'tailmed_enable_discounts' => isset($_POST['enable_discounts']) ? 'yes' : 'no',
            'tailmed_require_referrer' => isset($_POST['require_referrer']) ? 'yes' : 'no',
            'tailmed_terms_page' => intval($_POST['terms_page']),
            'tailmed_privacy_page' => intval($_POST['privacy_page']),
            'tailmed_rcvs_compliance' => isset($_POST['rcvs_compliance']) ? 'yes' : 'no',
            'tailmed_stripe_public_key' => sanitize_text_field($_POST['stripe_public_key']),
            'tailmed_stripe_secret_key' => sanitize_text_field($_POST['stripe_secret_key']),
            'tailmed_paypal_client_id' => sanitize_text_field($_POST['paypal_client_id']),
            'tailmed_paypal_secret' => sanitize_text_field($_POST['paypal_secret']),
            'tailmed_paypal_mode' => sanitize_text_field($_POST['paypal_mode'])
        );
        
        foreach ($settings as $key => $value) {
            update_option($key, $value);
        }
        
        echo '<div class="notice notice-success"><p>' . __('Settings saved successfully.', 'tailmed') . '</p></div>';
    }
}
