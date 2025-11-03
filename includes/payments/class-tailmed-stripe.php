<?php
/**
 * Stripe Payment Gateway (Stub Implementation)
 */

if (!defined('ABSPATH')) {
    exit;
}

class Tailmed_Stripe extends Tailmed_Payment_Gateway {
    
    private static $instance = null;
    private $public_key;
    private $secret_key;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        $this->id = 'stripe';
        $this->name = 'Stripe';
        $this->init();
    }
    
    /**
     * Initialize Stripe gateway
     */
    public function init() {
        $this->public_key = get_option('tailmed_stripe_public_key', '');
        $this->secret_key = get_option('tailmed_stripe_secret_key', '');
        $this->enabled = !empty($this->public_key) && !empty($this->secret_key);
        
        // Register AJAX handlers
        add_action('wp_ajax_tailmed_stripe_create_intent', array($this, 'ajax_create_intent'));
        add_action('wp_ajax_nopriv_tailmed_stripe_create_intent', array($this, 'ajax_create_intent'));
        
        add_action('wp_ajax_tailmed_stripe_confirm_payment', array($this, 'ajax_confirm_payment'));
        add_action('wp_ajax_nopriv_tailmed_stripe_confirm_payment', array($this, 'ajax_confirm_payment'));
        
        // Webhook handler
        add_action('rest_api_init', array($this, 'register_webhook'));
    }
    
    /**
     * Register webhook endpoint
     */
    public function register_webhook() {
        register_rest_route('tailmed/v1', '/stripe/webhook', array(
            'methods' => 'POST',
            'callback' => array($this, 'handle_webhook'),
            'permission_callback' => '__return_true'
        ));
    }
    
    /**
     * Process payment (stub)
     */
    public function process_payment($consultation_id, $amount, $currency) {
        // STUB: In production, this would use Stripe PHP SDK
        // For now, simulate successful payment
        
        $transaction_id = 'stripe_stub_' . wp_generate_password(24, false);
        
        // Record payment
        $payment_id = $this->record_payment(
            $consultation_id,
            $transaction_id,
            $amount,
            $currency,
            'completed',
            array('stub' => true, 'message' => 'Stub payment - replace with actual Stripe integration')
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
     * Create payment intent (stub)
     */
    public function create_payment_intent($amount, $currency, $metadata) {
        // STUB: In production, use Stripe::PaymentIntent::create()
        
        $intent_id = 'pi_stub_' . wp_generate_password(24, false);
        $client_secret = 'pi_stub_secret_' . wp_generate_password(32, false);
        
        return array(
            'success' => true,
            'intent_id' => $intent_id,
            'client_secret' => $client_secret,
            'amount' => $amount,
            'currency' => $currency,
            'status' => 'requires_payment_method',
            'message' => 'STUB: Replace with actual Stripe PaymentIntent creation'
        );
    }
    
    /**
     * Verify payment (stub)
     */
    public function verify_payment($transaction_id) {
        // STUB: In production, use Stripe::PaymentIntent::retrieve()
        
        return array(
            'success' => true,
            'status' => 'succeeded',
            'message' => 'STUB: Payment verification'
        );
    }
    
    /**
     * Refund payment (stub)
     */
    public function refund_payment($transaction_id, $amount) {
        // STUB: In production, use Stripe::Refund::create()
        
        $refund_id = 'refund_stub_' . wp_generate_password(24, false);
        
        return array(
            'success' => true,
            'refund_id' => $refund_id,
            'amount' => $amount,
            'message' => 'STUB: Refund processed'
        );
    }
    
    /**
     * AJAX: Create payment intent
     */
    public function ajax_create_intent() {
        check_ajax_referer('tailmed_nonce', 'nonce');
        
        $consultation_id = intval($_POST['consultation_id']);
        $amount = floatval($_POST['amount']);
        $currency = sanitize_text_field($_POST['currency']);
        
        $intent = $this->create_payment_intent(
            $amount * 100, // Convert to cents
            strtolower($currency),
            array('consultation_id' => $consultation_id)
        );
        
        if ($intent['success']) {
            wp_send_json_success($intent);
        } else {
            wp_send_json_error(array('message' => __('Failed to create payment intent', 'tailmed')));
        }
    }
    
    /**
     * AJAX: Confirm payment
     */
    public function ajax_confirm_payment() {
        check_ajax_referer('tailmed_nonce', 'nonce');
        
        $consultation_id = intval($_POST['consultation_id']);
        $payment_intent_id = sanitize_text_field($_POST['payment_intent_id']);
        
        // Verify payment
        $verification = $this->verify_payment($payment_intent_id);
        
        if ($verification['success'] && $verification['status'] === 'succeeded') {
            // Record payment
            global $wpdb;
            $consultation = $wpdb->get_row($wpdb->prepare(
                "SELECT * FROM {$wpdb->prefix}tailmed_consultations WHERE id = %d",
                $consultation_id
            ));
            
            if ($consultation) {
                $this->record_payment(
                    $consultation_id,
                    $payment_intent_id,
                    $consultation->final_amount,
                    get_option('tailmed_currency', 'GBP'),
                    'completed'
                );
                
                $this->update_consultation_payment_status($consultation_id, 'completed');
                $this->send_payment_notification($consultation_id, 'completed');
                
                wp_send_json_success(array('message' => __('Payment confirmed', 'tailmed')));
            }
        }
        
        wp_send_json_error(array('message' => __('Payment verification failed', 'tailmed')));
    }
    
    /**
     * Handle Stripe webhook (stub)
     */
    public function handle_webhook($request) {
        // STUB: In production, verify webhook signature and process events
        
        $payload = $request->get_body();
        $event = json_decode($payload);
        
        if (!$event) {
            return new WP_Error('invalid_payload', 'Invalid webhook payload', array('status' => 400));
        }
        
        // Log webhook for debugging
        error_log('Tailmed Stripe Webhook (STUB): ' . $event->type);
        
        return rest_ensure_response(array(
            'success' => true,
            'message' => 'Webhook received (stub)'
        ));
    }
    
    /**
     * Get public key for frontend
     */
    public function get_public_key() {
        return $this->public_key;
    }
}
