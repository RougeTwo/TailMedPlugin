<?php
/**
 * Base Payment Gateway Class
 */

if (!defined('ABSPATH')) {
    exit;
}

abstract class Tailmed_Payment_Gateway {
    
    protected $id;
    protected $name;
    protected $enabled = false;
    
    /**
     * Initialize gateway
     */
    abstract public function init();
    
    /**
     * Process payment
     */
    abstract public function process_payment($consultation_id, $amount, $currency);
    
    /**
     * Create payment intent
     */
    abstract public function create_payment_intent($amount, $currency, $metadata);
    
    /**
     * Verify payment
     */
    abstract public function verify_payment($transaction_id);
    
    /**
     * Refund payment
     */
    abstract public function refund_payment($transaction_id, $amount);
    
    /**
     * Get gateway ID
     */
    public function get_id() {
        return $this->id;
    }
    
    /**
     * Get gateway name
     */
    public function get_name() {
        return $this->name;
    }
    
    /**
     * Check if gateway is enabled
     */
    public function is_enabled() {
        return $this->enabled;
    }
    
    /**
     * Record payment in database
     */
    protected function record_payment($consultation_id, $transaction_id, $amount, $currency, $status, $response = null) {
        global $wpdb;
        
        $data = array(
            'consultation_id' => $consultation_id,
            'transaction_id' => $transaction_id,
            'payment_method' => $this->id,
            'amount' => $amount,
            'currency' => $currency,
            'status' => $status,
            'gateway_response' => $response ? json_encode($response) : null
        );
        
        $wpdb->insert(
            $wpdb->prefix . 'tailmed_payments',
            $data,
            array('%d', '%s', '%s', '%f', '%s', '%s', '%s')
        );
        
        return $wpdb->insert_id;
    }
    
    /**
     * Update consultation payment status
     */
    protected function update_consultation_payment_status($consultation_id, $status) {
        global $wpdb;
        
        $wpdb->update(
            $wpdb->prefix . 'tailmed_consultations',
            array('payment_status' => $status),
            array('id' => $consultation_id),
            array('%s'),
            array('%d')
        );
    }
    
    /**
     * Send payment notification email
     */
    protected function send_payment_notification($consultation_id, $status) {
        global $wpdb;
        
        $consultation = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}tailmed_consultations WHERE id = %d",
            $consultation_id
        ));
        
        if (!$consultation) {
            return;
        }
        
        $subject = sprintf(__('Payment %s - %s', 'tailmed'), ucfirst($status), $consultation->booking_reference);
        
        $message = sprintf(
            __("Dear %s,\n\nYour payment status has been updated to: %s\n\nBooking Reference: %s\nAmount: %s\n\nThank you.", 'tailmed'),
            $consultation->client_name,
            ucfirst($status),
            $consultation->booking_reference,
            get_option('tailmed_currency', 'GBP') . ' ' . number_format($consultation->final_amount, 2)
        );
        
        wp_mail($consultation->client_email, $subject, $message);
    }
}
