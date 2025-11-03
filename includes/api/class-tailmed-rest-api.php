<?php
/**
 * REST API Endpoints
 */

if (!defined('ABSPATH')) {
    exit;
}

class Tailmed_REST_API {
    
    private static $instance = null;
    private $namespace = 'tailmed/v1';
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        add_action('rest_api_init', array($this, 'register_routes'));
    }
    
    /**
     * Register REST API routes
     */
    public function register_routes() {
        // Fee Plans
        register_rest_route($this->namespace, '/fee-plans', array(
            'methods' => 'GET',
            'callback' => array($this, 'get_fee_plans'),
            'permission_callback' => '__return_true'
        ));
        
        register_rest_route($this->namespace, '/fee-plans/(?P<id>\d+)', array(
            'methods' => 'GET',
            'callback' => array($this, 'get_fee_plan'),
            'permission_callback' => '__return_true',
            'args' => array(
                'id' => array(
                    'validate_callback' => function($param) {
                        return is_numeric($param);
                    }
                )
            )
        ));
        
        // Referring Doctors
        register_rest_route($this->namespace, '/doctors', array(
            'methods' => 'GET',
            'callback' => array($this, 'get_doctors'),
            'permission_callback' => '__return_true'
        ));
        
        register_rest_route($this->namespace, '/doctors/(?P<id>\d+)', array(
            'methods' => 'GET',
            'callback' => array($this, 'get_doctor'),
            'permission_callback' => '__return_true',
            'args' => array(
                'id' => array(
                    'validate_callback' => function($param) {
                        return is_numeric($param);
                    }
                )
            )
        ));
        
        // Consultations
        register_rest_route($this->namespace, '/consultations', array(
            array(
                'methods' => 'GET',
                'callback' => array($this, 'get_consultations'),
                'permission_callback' => array($this, 'check_admin_permission')
            ),
            array(
                'methods' => 'POST',
                'callback' => array($this, 'create_consultation'),
                'permission_callback' => '__return_true'
            )
        ));
        
        register_rest_route($this->namespace, '/consultations/(?P<id>\d+)', array(
            'methods' => 'GET',
            'callback' => array($this, 'get_consultation'),
            'permission_callback' => array($this, 'check_admin_permission'),
            'args' => array(
                'id' => array(
                    'validate_callback' => function($param) {
                        return is_numeric($param);
                    }
                )
            )
        ));
        
        register_rest_route($this->namespace, '/consultations/(?P<id>\d+)/status', array(
            'methods' => 'PUT',
            'callback' => array($this, 'update_consultation_status'),
            'permission_callback' => array($this, 'check_admin_permission'),
            'args' => array(
                'id' => array(
                    'validate_callback' => function($param) {
                        return is_numeric($param);
                    }
                ),
                'status' => array(
                    'required' => true,
                    'validate_callback' => function($param) {
                        return in_array($param, array('pending', 'confirmed', 'completed', 'cancelled'));
                    }
                )
            )
        ));
        
        // Discount Validation
        register_rest_route($this->namespace, '/discounts/validate', array(
            'methods' => 'POST',
            'callback' => array($this, 'validate_discount'),
            'permission_callback' => '__return_true',
            'args' => array(
                'code' => array(
                    'required' => true,
                    'sanitize_callback' => 'sanitize_text_field'
                ),
                'amount' => array(
                    'required' => true,
                    'validate_callback' => function($param) {
                        return is_numeric($param) && $param > 0;
                    }
                )
            )
        ));
        
        // Pricing Quote
        register_rest_route($this->namespace, '/quote', array(
            'methods' => 'POST',
            'callback' => array($this, 'get_pricing_quote'),
            'permission_callback' => '__return_true',
            'args' => array(
                'fee_plan_id' => array(
                    'required' => true,
                    'validate_callback' => function($param) {
                        return is_numeric($param);
                    }
                ),
                'discount_code' => array(
                    'sanitize_callback' => 'sanitize_text_field'
                )
            )
        ));
        
        // Payment Intent (stub)
        register_rest_route($this->namespace, '/payment/intent', array(
            'methods' => 'POST',
            'callback' => array($this, 'create_payment_intent'),
            'permission_callback' => '__return_true',
            'args' => array(
                'consultation_id' => array(
                    'required' => true,
                    'validate_callback' => function($param) {
                        return is_numeric($param);
                    }
                ),
                'payment_method' => array(
                    'required' => true,
                    'validate_callback' => function($param) {
                        return in_array($param, array('stripe', 'paypal'));
                    }
                )
            )
        ));
        
        // Available Time Slots
        register_rest_route($this->namespace, '/availability', array(
            'methods' => 'GET',
            'callback' => array($this, 'get_availability'),
            'permission_callback' => '__return_true',
            'args' => array(
                'date' => array(
                    'required' => true,
                    'validate_callback' => function($param) {
                        return strtotime($param) !== false;
                    }
                )
            )
        ));
    }
    
    /**
     * Check admin permission
     */
    public function check_admin_permission() {
        return current_user_can('manage_options');
    }
    
    /**
     * GET /fee-plans - Get all active fee plans
     */
    public function get_fee_plans($request) {
        global $wpdb;
        
        $active_only = $request->get_param('active_only') !== 'false';
        
        $where = $active_only ? 'WHERE is_active = 1' : '';
        $fee_plans = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}tailmed_fee_plans $where ORDER BY sort_order ASC, name ASC");
        
        return rest_ensure_response(array(
            'success' => true,
            'data' => $fee_plans
        ));
    }
    
    /**
     * GET /fee-plans/{id} - Get single fee plan
     */
    public function get_fee_plan($request) {
        global $wpdb;
        
        $id = $request->get_param('id');
        $fee_plan = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$wpdb->prefix}tailmed_fee_plans WHERE id = %d", $id));
        
        if (!$fee_plan) {
            return new WP_Error('not_found', __('Fee plan not found', 'tailmed'), array('status' => 404));
        }
        
        return rest_ensure_response(array(
            'success' => true,
            'data' => $fee_plan
        ));
    }
    
    /**
     * GET /doctors - Get all active referring doctors
     */
    public function get_doctors($request) {
        global $wpdb;
        
        $active_only = $request->get_param('active_only') !== 'false';
        
        $where = $active_only ? 'WHERE is_active = 1' : '';
        $doctors = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}tailmed_doctors $where ORDER BY practice_name ASC");
        
        return rest_ensure_response(array(
            'success' => true,
            'data' => $doctors
        ));
    }
    
    /**
     * GET /doctors/{id} - Get single doctor
     */
    public function get_doctor($request) {
        global $wpdb;
        
        $id = $request->get_param('id');
        $doctor = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$wpdb->prefix}tailmed_doctors WHERE id = %d", $id));
        
        if (!$doctor) {
            return new WP_Error('not_found', __('Doctor not found', 'tailmed'), array('status' => 404));
        }
        
        return rest_ensure_response(array(
            'success' => true,
            'data' => $doctor
        ));
    }
    
    /**
     * GET /consultations - Get all consultations (admin only)
     */
    public function get_consultations($request) {
        global $wpdb;
        
        $page = $request->get_param('page') ?: 1;
        $per_page = $request->get_param('per_page') ?: 20;
        $offset = ($page - 1) * $per_page;
        
        $status = $request->get_param('status');
        $where = $status ? $wpdb->prepare('WHERE status = %s', $status) : '';
        
        $consultations = $wpdb->get_results($wpdb->prepare(
            "SELECT c.*, f.name as fee_plan_name, d.practice_name 
            FROM {$wpdb->prefix}tailmed_consultations c
            LEFT JOIN {$wpdb->prefix}tailmed_fee_plans f ON c.fee_plan_id = f.id
            LEFT JOIN {$wpdb->prefix}tailmed_doctors d ON c.referring_doctor_id = d.id
            $where
            ORDER BY c.scheduled_datetime DESC
            LIMIT %d OFFSET %d",
            $per_page,
            $offset
        ));
        
        $total = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}tailmed_consultations $where");
        
        return rest_ensure_response(array(
            'success' => true,
            'data' => $consultations,
            'pagination' => array(
                'total' => (int)$total,
                'page' => (int)$page,
                'per_page' => (int)$per_page,
                'total_pages' => ceil($total / $per_page)
            )
        ));
    }
    
    /**
     * GET /consultations/{id} - Get single consultation
     */
    public function get_consultation($request) {
        global $wpdb;
        
        $id = $request->get_param('id');
        $consultation = $wpdb->get_row($wpdb->prepare(
            "SELECT c.*, f.name as fee_plan_name, d.practice_name, d.contact_name 
            FROM {$wpdb->prefix}tailmed_consultations c
            LEFT JOIN {$wpdb->prefix}tailmed_fee_plans f ON c.fee_plan_id = f.id
            LEFT JOIN {$wpdb->prefix}tailmed_doctors d ON c.referring_doctor_id = d.id
            WHERE c.id = %d",
            $id
        ));
        
        if (!$consultation) {
            return new WP_Error('not_found', __('Consultation not found', 'tailmed'), array('status' => 404));
        }
        
        return rest_ensure_response(array(
            'success' => true,
            'data' => $consultation
        ));
    }
    
    /**
     * POST /consultations - Create new consultation
     */
    public function create_consultation($request) {
        global $wpdb;
        
        // Generate unique booking reference
        $booking_reference = 'TM-' . strtoupper(wp_generate_password(8, false));
        
        $data = array(
            'booking_reference' => $booking_reference,
            'fee_plan_id' => $request->get_param('fee_plan_id'),
            'referring_doctor_id' => $request->get_param('referring_doctor_id'),
            'client_name' => sanitize_text_field($request->get_param('client_name')),
            'client_email' => sanitize_email($request->get_param('client_email')),
            'client_phone' => sanitize_text_field($request->get_param('client_phone')),
            'pet_name' => sanitize_text_field($request->get_param('pet_name')),
            'pet_species' => sanitize_text_field($request->get_param('pet_species')),
            'pet_breed' => sanitize_text_field($request->get_param('pet_breed')),
            'pet_age' => sanitize_text_field($request->get_param('pet_age')),
            'consultation_reason' => sanitize_textarea_field($request->get_param('consultation_reason')),
            'scheduled_datetime' => sanitize_text_field($request->get_param('scheduled_datetime')),
            'total_amount' => floatval($request->get_param('total_amount')),
            'discount_code' => sanitize_text_field($request->get_param('discount_code')),
            'discount_amount' => floatval($request->get_param('discount_amount')),
            'final_amount' => floatval($request->get_param('final_amount')),
            'payment_method' => sanitize_text_field($request->get_param('payment_method')),
            'status' => 'pending',
            'payment_status' => 'pending'
        );
        
        $inserted = $wpdb->insert(
            $wpdb->prefix . 'tailmed_consultations',
            $data,
            array('%s', '%d', '%d', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%f', '%s', '%f', '%f', '%s', '%s', '%s')
        );
        
        if ($inserted) {
            $consultation_id = $wpdb->insert_id;
            
            // Update discount usage
            if (!empty($data['discount_code'])) {
                $wpdb->query($wpdb->prepare(
                    "UPDATE {$wpdb->prefix}tailmed_discounts SET used_count = used_count + 1 WHERE code = %s",
                    $data['discount_code']
                ));
            }
            
            return rest_ensure_response(array(
                'success' => true,
                'data' => array(
                    'consultation_id' => $consultation_id,
                    'booking_reference' => $booking_reference
                ),
                'message' => __('Consultation created successfully', 'tailmed')
            ));
        }
        
        return new WP_Error('creation_failed', __('Failed to create consultation', 'tailmed'), array('status' => 500));
    }
    
    /**
     * PUT /consultations/{id}/status - Update consultation status
     */
    public function update_consultation_status($request) {
        global $wpdb;
        
        $id = $request->get_param('id');
        $status = $request->get_param('status');
        
        $updated = $wpdb->update(
            $wpdb->prefix . 'tailmed_consultations',
            array('status' => $status),
            array('id' => $id),
            array('%s'),
            array('%d')
        );
        
        if ($updated !== false) {
            return rest_ensure_response(array(
                'success' => true,
                'message' => __('Status updated successfully', 'tailmed')
            ));
        }
        
        return new WP_Error('update_failed', __('Failed to update status', 'tailmed'), array('status' => 500));
    }
    
    /**
     * POST /discounts/validate - Validate discount code
     */
    public function validate_discount($request) {
        global $wpdb;
        
        $code = strtoupper($request->get_param('code'));
        $amount = floatval($request->get_param('amount'));
        
        $discount = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}tailmed_discounts WHERE code = %s AND is_active = 1",
            $code
        ));
        
        if (!$discount) {
            return new WP_Error('invalid_code', __('Invalid discount code', 'tailmed'), array('status' => 400));
        }
        
        // Check validity dates
        $now = current_time('mysql');
        if ($discount->valid_from && $discount->valid_from > $now) {
            return new WP_Error('not_valid_yet', __('This discount code is not yet valid', 'tailmed'), array('status' => 400));
        }
        if ($discount->valid_until && $discount->valid_until < $now) {
            return new WP_Error('expired', __('This discount code has expired', 'tailmed'), array('status' => 400));
        }
        
        // Check usage limit
        if ($discount->max_uses > 0 && $discount->used_count >= $discount->max_uses) {
            return new WP_Error('usage_limit', __('This discount code has reached its usage limit', 'tailmed'), array('status' => 400));
        }
        
        // Check minimum amount
        if ($discount->min_amount > 0 && $amount < $discount->min_amount) {
            return new WP_Error('min_amount', sprintf(__('Minimum order amount of %s required', 'tailmed'), get_option('tailmed_currency', 'GBP') . ' ' . number_format($discount->min_amount, 2)), array('status' => 400));
        }
        
        // Calculate discount
        $discount_amount = 0;
        if ($discount->discount_type === 'percentage') {
            $discount_amount = ($amount * $discount->discount_value) / 100;
        } else {
            $discount_amount = $discount->discount_value;
        }
        
        $discount_amount = min($discount_amount, $amount);
        
        return rest_ensure_response(array(
            'success' => true,
            'data' => array(
                'discount_amount' => $discount_amount,
                'final_amount' => $amount - $discount_amount,
                'discount_type' => $discount->discount_type,
                'discount_value' => $discount->discount_value
            )
        ));
    }
    
    /**
     * POST /quote - Get pricing quote
     */
    public function get_pricing_quote($request) {
        global $wpdb;
        
        $fee_plan_id = $request->get_param('fee_plan_id');
        $discount_code = $request->get_param('discount_code');
        
        $fee_plan = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$wpdb->prefix}tailmed_fee_plans WHERE id = %d AND is_active = 1", $fee_plan_id));
        
        if (!$fee_plan) {
            return new WP_Error('invalid_plan', __('Invalid fee plan', 'tailmed'), array('status' => 400));
        }
        
        $base_price = floatval($fee_plan->base_price);
        $discount_amount = 0;
        
        if (!empty($discount_code)) {
            $discount = $wpdb->get_row($wpdb->prepare(
                "SELECT * FROM {$wpdb->prefix}tailmed_discounts WHERE code = %s AND is_active = 1",
                strtoupper($discount_code)
            ));
            
            if ($discount) {
                if ($discount->discount_type === 'percentage') {
                    $discount_amount = ($base_price * $discount->discount_value) / 100;
                } else {
                    $discount_amount = $discount->discount_value;
                }
                $discount_amount = min($discount_amount, $base_price);
            }
        }
        
        return rest_ensure_response(array(
            'success' => true,
            'data' => array(
                'fee_plan' => $fee_plan->name,
                'base_price' => $base_price,
                'discount_amount' => $discount_amount,
                'final_amount' => $base_price - $discount_amount,
                'currency' => get_option('tailmed_currency', 'GBP')
            )
        ));
    }
    
    /**
     * POST /payment/intent - Create payment intent (stub)
     */
    public function create_payment_intent($request) {
        $consultation_id = $request->get_param('consultation_id');
        $payment_method = $request->get_param('payment_method');
        
        // This is a stub - actual implementation would integrate with Stripe/PayPal
        return rest_ensure_response(array(
            'success' => true,
            'data' => array(
                'payment_intent_id' => 'pi_stub_' . wp_generate_password(16, false),
                'client_secret' => 'cs_stub_' . wp_generate_password(32, false),
                'status' => 'requires_payment_method',
                'message' => __('Payment intent created (stub)', 'tailmed')
            )
        ));
    }
    
    /**
     * GET /availability - Get available time slots
     */
    public function get_availability($request) {
        global $wpdb;
        
        $date = $request->get_param('date');
        
        // Get existing bookings for the date
        $bookings = $wpdb->get_results($wpdb->prepare(
            "SELECT scheduled_datetime FROM {$wpdb->prefix}tailmed_consultations 
            WHERE DATE(scheduled_datetime) = %s AND status != 'cancelled'",
            $date
        ));
        
        $booked_times = array();
        foreach ($bookings as $booking) {
            $booked_times[] = date('H:i', strtotime($booking->scheduled_datetime));
        }
        
        // Generate available slots (9 AM to 5 PM, 30-minute intervals)
        $available_slots = array();
        $start_hour = 9;
        $end_hour = 17;
        
        for ($hour = $start_hour; $hour < $end_hour; $hour++) {
            for ($minute = 0; $minute < 60; $minute += 30) {
                $time = sprintf('%02d:%02d', $hour, $minute);
                if (!in_array($time, $booked_times)) {
                    $available_slots[] = $time;
                }
            }
        }
        
        return rest_ensure_response(array(
            'success' => true,
            'data' => array(
                'date' => $date,
                'available_slots' => $available_slots,
                'booked_slots' => $booked_times
            )
        ));
    }
}
