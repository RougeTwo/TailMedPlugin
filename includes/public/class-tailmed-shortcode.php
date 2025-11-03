<?php
/**
 * Public Shortcode Handler
 */

if (!defined('ABSPATH')) {
    exit;
}

class Tailmed_Shortcode {
    
    private static $instance = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        add_shortcode('tailmed_telemed', array($this, 'render_booking_form'));
        add_action('wp_ajax_tailmed_validate_discount', array($this, 'ajax_validate_discount'));
        add_action('wp_ajax_nopriv_tailmed_validate_discount', array($this, 'ajax_validate_discount'));
        add_action('wp_ajax_tailmed_create_booking', array($this, 'ajax_create_booking'));
        add_action('wp_ajax_nopriv_tailmed_create_booking', array($this, 'ajax_create_booking'));
    }
    
    /**
     * Render booking form shortcode
     */
    public function render_booking_form($atts) {
        global $wpdb;
        
        // Get active fee plans
        $fee_plans = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}tailmed_fee_plans WHERE is_active = 1 ORDER BY sort_order ASC, name ASC");
        
        // Get active referring doctors
        $doctors = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}tailmed_doctors WHERE is_active = 1 ORDER BY practice_name ASC");
        
        // Check if discounts are enabled
        $discounts_enabled = get_option('tailmed_enable_discounts', 'yes') === 'yes';
        $require_referrer = get_option('tailmed_require_referrer', 'no') === 'yes';
        
        ob_start();
        ?>
        <div class="tailmed-booking-wrapper" id="tailmed-booking-form">
            <div class="tailmed-booking-container">
                
                <!-- Step 1: Select Fee Plan -->
                <div class="tailmed-step tailmed-step-active" data-step="1">
                    <h2 class="tailmed-step-title"><?php _e('Select Consultation Type', 'tailmed'); ?></h2>
                    
                    <?php if (empty($fee_plans)) : ?>
                        <p class="tailmed-error"><?php _e('No consultation types are currently available. Please contact us directly.', 'tailmed'); ?></p>
                    <?php else : ?>
                        <div class="tailmed-fee-plans">
                            <?php foreach ($fee_plans as $plan) : ?>
                                <div class="tailmed-fee-plan" data-plan-id="<?php echo esc_attr($plan->id); ?>" data-plan-price="<?php echo esc_attr($plan->base_price); ?>">
                                    <div class="tailmed-fee-plan-header">
                                        <h3><?php echo esc_html($plan->name); ?></h3>
                                        <div class="tailmed-fee-plan-price">
                                            <span class="tailmed-currency"><?php echo get_option('tailmed_currency', 'GBP'); ?></span>
                                            <span class="tailmed-amount"><?php echo number_format($plan->base_price, 2); ?></span>
                                        </div>
                                    </div>
                                    <?php if ($plan->description) : ?>
                                        <p class="tailmed-fee-plan-description"><?php echo esc_html($plan->description); ?></p>
                                    <?php endif; ?>
                                    <div class="tailmed-fee-plan-meta">
                                        <span class="tailmed-duration"><?php echo sprintf(__('%d minutes', 'tailmed'), $plan->duration_minutes); ?></span>
                                    </div>
                                    <button type="button" class="tailmed-btn tailmed-btn-primary tailmed-select-plan"><?php _e('Select', 'tailmed'); ?></button>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Step 2: Client & Pet Information -->
                <div class="tailmed-step" data-step="2">
                    <h2 class="tailmed-step-title"><?php _e('Your Information', 'tailmed'); ?></h2>
                    
                    <form id="tailmed-booking-details-form" class="tailmed-form">
                        <div class="tailmed-form-section">
                            <h3><?php _e('Client Details', 'tailmed'); ?></h3>
                            
                            <div class="tailmed-form-group">
                                <label for="client_name"><?php _e('Your Name', 'tailmed'); ?> *</label>
                                <input type="text" id="client_name" name="client_name" required>
                            </div>
                            
                            <div class="tailmed-form-row">
                                <div class="tailmed-form-group">
                                    <label for="client_email"><?php _e('Email Address', 'tailmed'); ?> *</label>
                                    <input type="email" id="client_email" name="client_email" required>
                                </div>
                                
                                <div class="tailmed-form-group">
                                    <label for="client_phone"><?php _e('Phone Number', 'tailmed'); ?></label>
                                    <input type="tel" id="client_phone" name="client_phone">
                                </div>
                            </div>
                        </div>
                        
                        <div class="tailmed-form-section">
                            <h3><?php _e('Pet Details', 'tailmed'); ?></h3>
                            
                            <div class="tailmed-form-group">
                                <label for="pet_name"><?php _e('Pet Name', 'tailmed'); ?> *</label>
                                <input type="text" id="pet_name" name="pet_name" required>
                            </div>
                            
                            <div class="tailmed-form-row">
                                <div class="tailmed-form-group">
                                    <label for="pet_species"><?php _e('Species', 'tailmed'); ?></label>
                                    <select id="pet_species" name="pet_species">
                                        <option value=""><?php _e('Select species', 'tailmed'); ?></option>
                                        <option value="Dog"><?php _e('Dog', 'tailmed'); ?></option>
                                        <option value="Cat"><?php _e('Cat', 'tailmed'); ?></option>
                                        <option value="Rabbit"><?php _e('Rabbit', 'tailmed'); ?></option>
                                        <option value="Bird"><?php _e('Bird', 'tailmed'); ?></option>
                                        <option value="Other"><?php _e('Other', 'tailmed'); ?></option>
                                    </select>
                                </div>
                                
                                <div class="tailmed-form-group">
                                    <label for="pet_breed"><?php _e('Breed', 'tailmed'); ?></label>
                                    <input type="text" id="pet_breed" name="pet_breed">
                                </div>
                                
                                <div class="tailmed-form-group">
                                    <label for="pet_age"><?php _e('Age', 'tailmed'); ?></label>
                                    <input type="text" id="pet_age" name="pet_age" placeholder="e.g., 3 years">
                                </div>
                            </div>
                            
                            <div class="tailmed-form-group">
                                <label for="consultation_reason"><?php _e('Reason for Consultation', 'tailmed'); ?> *</label>
                                <textarea id="consultation_reason" name="consultation_reason" rows="4" required></textarea>
                            </div>
                        </div>
                        
                        <?php if (!empty($doctors)) : ?>
                        <div class="tailmed-form-section">
                            <h3><?php _e('Referring Veterinary Practice', 'tailmed'); ?><?php echo $require_referrer ? ' *' : ' (' . __('Optional', 'tailmed') . ')'; ?></h3>
                            
                            <div class="tailmed-form-group">
                                <label for="referring_doctor_id"><?php _e('Select Practice', 'tailmed'); ?></label>
                                <select id="referring_doctor_id" name="referring_doctor_id" <?php echo $require_referrer ? 'required' : ''; ?>>
                                    <option value=""><?php _e('Select a practice', 'tailmed'); ?></option>
                                    <?php foreach ($doctors as $doctor) : ?>
                                        <option value="<?php echo esc_attr($doctor->id); ?>">
                                            <?php echo esc_html($doctor->practice_name . ' - ' . $doctor->contact_name); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <div class="tailmed-form-actions">
                            <button type="button" class="tailmed-btn tailmed-btn-secondary tailmed-prev-step"><?php _e('Back', 'tailmed'); ?></button>
                            <button type="button" class="tailmed-btn tailmed-btn-primary tailmed-next-step"><?php _e('Continue', 'tailmed'); ?></button>
                        </div>
                    </form>
                </div>
                
                <!-- Step 3: Schedule & Payment -->
                <div class="tailmed-step" data-step="3">
                    <h2 class="tailmed-step-title"><?php _e('Schedule & Payment', 'tailmed'); ?></h2>
                    
                    <form id="tailmed-payment-form" class="tailmed-form">
                        <div class="tailmed-form-section">
                            <h3><?php _e('Preferred Date & Time', 'tailmed'); ?></h3>
                            
                            <div class="tailmed-form-row">
                                <div class="tailmed-form-group">
                                    <label for="consultation_date"><?php _e('Date', 'tailmed'); ?> *</label>
                                    <input type="date" id="consultation_date" name="consultation_date" required>
                                </div>
                                
                                <div class="tailmed-form-group">
                                    <label for="consultation_time"><?php _e('Time', 'tailmed'); ?> *</label>
                                    <input type="time" id="consultation_time" name="consultation_time" required>
                                </div>
                            </div>
                        </div>
                        
                        <?php if ($discounts_enabled) : ?>
                        <div class="tailmed-form-section">
                            <h3><?php _e('Discount Code', 'tailmed'); ?></h3>
                            
                            <div class="tailmed-form-group">
                                <div class="tailmed-discount-input">
                                    <input type="text" id="discount_code" name="discount_code" placeholder="<?php _e('Enter discount code', 'tailmed'); ?>">
                                    <button type="button" class="tailmed-btn tailmed-btn-secondary" id="tailmed-apply-discount"><?php _e('Apply', 'tailmed'); ?></button>
                                </div>
                                <div id="tailmed-discount-message"></div>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <div class="tailmed-form-section">
                            <h3><?php _e('Payment Summary', 'tailmed'); ?></h3>
                            
                            <div class="tailmed-price-summary">
                                <div class="tailmed-price-row">
                                    <span><?php _e('Consultation Fee', 'tailmed'); ?></span>
                                    <span id="tailmed-base-price">£0.00</span>
                                </div>
                                <div class="tailmed-price-row tailmed-discount-row" style="display: none;">
                                    <span><?php _e('Discount', 'tailmed'); ?></span>
                                    <span id="tailmed-discount-amount">-£0.00</span>
                                </div>
                                <div class="tailmed-price-row tailmed-total-row">
                                    <span><?php _e('Total', 'tailmed'); ?></span>
                                    <span id="tailmed-total-price">£0.00</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="tailmed-form-section">
                            <h3><?php _e('Payment Method', 'tailmed'); ?></h3>
                            
                            <div class="tailmed-payment-methods">
                                <label class="tailmed-payment-method">
                                    <input type="radio" name="payment_method" value="stripe" checked>
                                    <span><?php _e('Credit/Debit Card (Stripe)', 'tailmed'); ?></span>
                                </label>
                                <label class="tailmed-payment-method">
                                    <input type="radio" name="payment_method" value="paypal">
                                    <span><?php _e('PayPal', 'tailmed'); ?></span>
                                </label>
                            </div>
                            
                            <div id="tailmed-payment-element"></div>
                        </div>
                        
                        <div class="tailmed-form-actions">
                            <button type="button" class="tailmed-btn tailmed-btn-secondary tailmed-prev-step"><?php _e('Back', 'tailmed'); ?></button>
                            <button type="submit" class="tailmed-btn tailmed-btn-primary" id="tailmed-submit-booking"><?php _e('Complete Booking', 'tailmed'); ?></button>
                        </div>
                    </form>
                </div>
                
                <!-- Step 4: Confirmation -->
                <div class="tailmed-step" data-step="4">
                    <div class="tailmed-confirmation">
                        <div class="tailmed-confirmation-icon">✓</div>
                        <h2><?php _e('Booking Confirmed!', 'tailmed'); ?></h2>
                        <p><?php _e('Your consultation has been successfully booked.', 'tailmed'); ?></p>
                        <div id="tailmed-booking-details"></div>
                        <p><?php _e('A confirmation email has been sent to your email address with all the details.', 'tailmed'); ?></p>
                    </div>
                </div>
                
                <!-- Progress Indicator -->
                <div class="tailmed-progress">
                    <div class="tailmed-progress-step tailmed-progress-active" data-step="1">
                        <span class="tailmed-progress-number">1</span>
                        <span class="tailmed-progress-label"><?php _e('Select Plan', 'tailmed'); ?></span>
                    </div>
                    <div class="tailmed-progress-step" data-step="2">
                        <span class="tailmed-progress-number">2</span>
                        <span class="tailmed-progress-label"><?php _e('Your Info', 'tailmed'); ?></span>
                    </div>
                    <div class="tailmed-progress-step" data-step="3">
                        <span class="tailmed-progress-number">3</span>
                        <span class="tailmed-progress-label"><?php _e('Payment', 'tailmed'); ?></span>
                    </div>
                    <div class="tailmed-progress-step" data-step="4">
                        <span class="tailmed-progress-number">4</span>
                        <span class="tailmed-progress-label"><?php _e('Confirmed', 'tailmed'); ?></span>
                    </div>
                </div>
                
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
    
    /**
     * AJAX: Validate discount code
     */
    public function ajax_validate_discount() {
        check_ajax_referer('tailmed_nonce', 'nonce');
        
        global $wpdb;
        
        $code = strtoupper(sanitize_text_field($_POST['code']));
        $amount = floatval($_POST['amount']);
        
        $discount = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}tailmed_discounts WHERE code = %s AND is_active = 1",
            $code
        ));
        
        if (!$discount) {
            wp_send_json_error(array('message' => __('Invalid discount code.', 'tailmed')));
        }
        
        // Check validity dates
        $now = current_time('mysql');
        if ($discount->valid_from && $discount->valid_from > $now) {
            wp_send_json_error(array('message' => __('This discount code is not yet valid.', 'tailmed')));
        }
        if ($discount->valid_until && $discount->valid_until < $now) {
            wp_send_json_error(array('message' => __('This discount code has expired.', 'tailmed')));
        }
        
        // Check usage limit
        if ($discount->max_uses > 0 && $discount->used_count >= $discount->max_uses) {
            wp_send_json_error(array('message' => __('This discount code has reached its usage limit.', 'tailmed')));
        }
        
        // Check minimum amount
        if ($discount->min_amount > 0 && $amount < $discount->min_amount) {
            wp_send_json_error(array('message' => sprintf(__('Minimum order amount of %s required.', 'tailmed'), get_option('tailmed_currency', 'GBP') . ' ' . number_format($discount->min_amount, 2))));
        }
        
        // Calculate discount
        $discount_amount = 0;
        if ($discount->discount_type === 'percentage') {
            $discount_amount = ($amount * $discount->discount_value) / 100;
        } else {
            $discount_amount = $discount->discount_value;
        }
        
        // Ensure discount doesn't exceed total
        $discount_amount = min($discount_amount, $amount);
        
        wp_send_json_success(array(
            'discount_amount' => $discount_amount,
            'final_amount' => $amount - $discount_amount,
            'message' => sprintf(__('Discount applied: %s off!', 'tailmed'), 
                $discount->discount_type === 'percentage' ? $discount->discount_value . '%' : get_option('tailmed_currency', 'GBP') . ' ' . number_format($discount->discount_value, 2))
        ));
    }
    
    /**
     * AJAX: Create booking
     */
    public function ajax_create_booking() {
        check_ajax_referer('tailmed_nonce', 'nonce');
        
        global $wpdb;
        
        // Generate unique booking reference
        $booking_reference = 'TM-' . strtoupper(wp_generate_password(8, false));
        
        // Prepare data
        $data = array(
            'booking_reference' => $booking_reference,
            'fee_plan_id' => intval($_POST['fee_plan_id']),
            'referring_doctor_id' => !empty($_POST['referring_doctor_id']) ? intval($_POST['referring_doctor_id']) : null,
            'client_name' => sanitize_text_field($_POST['client_name']),
            'client_email' => sanitize_email($_POST['client_email']),
            'client_phone' => sanitize_text_field($_POST['client_phone']),
            'pet_name' => sanitize_text_field($_POST['pet_name']),
            'pet_species' => sanitize_text_field($_POST['pet_species']),
            'pet_breed' => sanitize_text_field($_POST['pet_breed']),
            'pet_age' => sanitize_text_field($_POST['pet_age']),
            'consultation_reason' => sanitize_textarea_field($_POST['consultation_reason']),
            'scheduled_datetime' => sanitize_text_field($_POST['scheduled_datetime']),
            'total_amount' => floatval($_POST['total_amount']),
            'discount_code' => !empty($_POST['discount_code']) ? strtoupper(sanitize_text_field($_POST['discount_code'])) : null,
            'discount_amount' => floatval($_POST['discount_amount']),
            'final_amount' => floatval($_POST['final_amount']),
            'payment_method' => sanitize_text_field($_POST['payment_method']),
            'status' => 'pending',
            'payment_status' => 'pending'
        );
        
        // Insert consultation
        $inserted = $wpdb->insert(
            $wpdb->prefix . 'tailmed_consultations',
            $data,
            array('%s', '%d', '%d', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%f', '%s', '%f', '%f', '%s', '%s', '%s')
        );
        
        if ($inserted) {
            $consultation_id = $wpdb->insert_id;
            
            // Update discount usage if applicable
            if (!empty($data['discount_code'])) {
                $wpdb->query($wpdb->prepare(
                    "UPDATE {$wpdb->prefix}tailmed_discounts SET used_count = used_count + 1 WHERE code = %s",
                    $data['discount_code']
                ));
            }
            
            // Send confirmation email (simplified)
            $this->send_confirmation_email($data);
            
            wp_send_json_success(array(
                'booking_reference' => $booking_reference,
                'consultation_id' => $consultation_id,
                'message' => __('Booking created successfully!', 'tailmed')
            ));
        } else {
            wp_send_json_error(array('message' => __('Failed to create booking. Please try again.', 'tailmed')));
        }
    }
    
    /**
     * Send confirmation email
     */
    private function send_confirmation_email($data) {
        $to = $data['client_email'];
        $subject = sprintf(__('Booking Confirmation - %s', 'tailmed'), $data['booking_reference']);
        
        $message = sprintf(
            __("Dear %s,\n\nYour telemedicine consultation has been confirmed.\n\nBooking Reference: %s\nPet Name: %s\nScheduled: %s\nTotal Amount: %s\n\nThank you for choosing Tailmed.", 'tailmed'),
            $data['client_name'],
            $data['booking_reference'],
            $data['pet_name'],
            date_i18n(get_option('date_format') . ' ' . get_option('time_format'), strtotime($data['scheduled_datetime'])),
            get_option('tailmed_currency', 'GBP') . ' ' . number_format($data['final_amount'], 2)
        );
        
        wp_mail($to, $subject, $message);
    }
}
