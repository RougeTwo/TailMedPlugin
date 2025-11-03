<?php
/**
 * PayPal Payment Gateway (Stub Implementation)
 */

if (!defined('ABSPATH')) {
    exit;
}

class Tailmed_PayPal extends Tailmed_Payment_Gateway {
    
    private static $instance = null;
    private $client_id;
    private $secret;
    private $mode; // 'sandbox' or 'live'
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        $this->id = 'paypal';
        $this->name = 'PayPal';
        $this->init();
    }
    
    /**
     * Initialize PayPal gateway
     */
    public function init() {
        $this->client_id = get_option('tailmed_paypal_client_id', '');
        $this->secret = get_option('tailmed_paypal_secret', '');
        $this->mode = get_option('tailmed_paypal_mode', 'sandbox');
        $this->enabled = !empty($this->client_id) && !empty($this->secret);
        
        // Register AJAX handlers
        add_action('wp_ajax_tailmed_paypal_create_order', array($this, 'ajax_create_order'));
        add_action('wp_ajax_nopriv_tailmed_paypal_create_order', array($this, 'ajax_create_order'));
        
        add_action('wp_ajax_tailmed_paypal_capture_order', array($this, 'ajax_capture_order'));
        add_action('wp_ajax_nopriv_tailmed_paypal_capture_order', array($this, 'ajax_capture_order'));
        
        // Webhook handler
        add_action('rest_api_init', array($this, 'register_webhook'));
    }
    
    /**
     * Register webhook endpoint
     */
    public function register_webhook() {
        register_rest_route('tailmed/v1', '/paypal/webhook', array(
            'methods' => 'POST',
            'callback' => array($this, 'handle_webhook'),
            'permission_callback' => '__return_true'
        ));
    }
    
    /**
     * Process payment (stub)
     */
    public function process_payment($consultation_id, $amount, $currency) {
        // STUB: In production, this would use PayPal REST API
        
        $transaction_id = 'paypal_stub_' . wp_generate_password(24, false);
        
        // Record payment
        $payment_id = $this->record_payment(
            $consultation_id,
            $transaction_id,
            $amount,
            $currency,
            'completed',
            array('stub' => true, 'message' => 'Stub payment - replace with actual PayPal integration')
        );
        
        // Update consultation
        $this->update_consultation_payment_status($consultation_id, 'completed');
        
        // Send notification
        $this->send_payment_notification($consultation_id, 'completed');
        
        return array(
            'success' => true,
            'transaction_id' => $transaction_id,
            'payment_id' => $payment_id
        );
    }
    
    /**
     * Create payment intent (PayPal Order) (stub)
     */
    public function create_payment_intent($amount, $currency, $metadata) {
        // STUB: In production, use PayPal Orders API
        
        $order_id = 'paypal_order_stub_' . wp_generate_password(24, false);
        
        return array(
            'success' => true,
            'order_id' => $order_id,
            'amount' => $amount,
            'currency' => strtoupper($currency),
            'status' => 'CREATED',
            'message' => 'STUB: Replace with actual PayPal Order creation'
        );
    }
    
    /**
     * Verify payment (stub)
     */
    public function verify_payment($transaction_id) {
        // STUB: In production, use PayPal Orders API to get order details
        
        return array(
            'success' => true,
            'status' => 'COMPLETED',
            'message' => 'STUB: Payment verification'
        );
    }
    
    /**
     * Refund payment (stub)
     */
    public function refund_payment($transaction_id, $amount) {
        // STUB: In production, use PayPal Payments API
        
        $refund_id = 'paypal_refund_stub_' . wp_generate_password(24, false);
        
        return array(
            'success' => true,
            'refund_id' => $refund_id,
            'amount' => $amount,
            'message' => 'STUB: Refund processed'
        );
    }
    
    /**
     * Capture PayPal order (stub)
     */
    public function capture_order($order_id) {
        // STUB: In production, use PayPal Orders API to capture
        
        $capture_id = 'paypal_capture_stub_' . wp_generate_password(24, false);
        
        return array(
            'success' => true,
            'capture_id' => $capture_id,
            'status' => 'COMPLETED',
            'message' => 'STUB: Order captured'
        );
    }
    
    /**
     * AJAX: Create PayPal order
     */
    public function ajax_create_order() {
        check_ajax_referer('tailmed_nonce', 'nonce');
        
        $consultation_id = intval($_POST['consultation_id']);
        $amount = floatval($_POST['amount']);
        $currency = sanitize_text_field($_POST['currency']);
        
        $order = $this->create_payment_intent(
            $amount,
            strtoupper($currency),
            array('consultation_id' => $consultation_id)
        );
        
        if ($order['success']) {
            wp_send_json_success($order);
        } else {
            wp_send_json_error(array('message' => __('Failed to create PayPal order', 'tailmed')));
        }
    }
    
    /**
     * AJAX: Capture PayPal order
     */
    public function ajax_capture_order() {
        check_ajax_referer('tailmed_nonce', 'nonce');
        
        $consultation_id = intval($_POST['consultation_id']);
        $order_id = sanitize_text_field($_POST['order_id']);
        
        // Capture order
        $capture = $this->capture_order($order_id);
        
        if ($capture['success'] && $capture['status'] === 'COMPLETED') {
            // Record payment
            global $wpdb;
            $consultation = $wpdb->get_row($wpdb->prepare(
                "SELECT * FROM {$wpdb->prefix}tailmed_consultations WHERE id = %d",
                $consultation_id
            ));
            
            if ($consultation) {
                $this->record_payment(
                    $consultation_id,
                    $order_id,
                    $consultation->final_amount,
                    get_option('tailmed_currency', 'GBP'),
                    'completed'
                );
                
                $this->update_consultation_payment_status($consultation_id, 'completed');
                $this->send_payment_notification($consultation_id, 'completed');
                
                wp_send_json_success(array('message' => __('Payment completed', 'tailmed')));
            }
        }
        
        wp_send_json_error(array('message' => __('Payment capture failed', 'tailmed')));
    }
    
    /**
     * Handle PayPal webhook (stub)
     */
    public function handle_webhook($request) {
        // STUB: In production, verify webhook signature and process events
        
        $payload = $request->get_body();
        $event = json_decode($payload);
        
        if (!$event) {
            return new WP_Error('invalid_payload', 'Invalid webhook payload', array('status' => 400));
        }
        
        // Log webhook for debugging
        error_log('Tailmed PayPal Webhook (STUB): ' . $event->event_type);
        
        return rest_ensure_response(array(
            'success' => true,
            'message' => 'Webhook received (stub)'
        ));
    }
    
    /**
     * Get client ID for frontend
     */
    public function get_client_id() {
        return $this->client_id;
    }
    
    /**
     * Get PayPal SDK URL
     */
    public function get_sdk_url() {
        $client_id = $this->get_client_id();
        $currency = get_option('tailmed_currency', 'GBP');
        
        return "https://www.paypal.com/sdk/js?client-id={$client_id}&currency={$currency}";
    }
}
