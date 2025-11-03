<?php
/**
 * Database Schema and Operations
 */

if (!defined('ABSPATH')) {
    exit;
}

class Tailmed_Database {
    
    /**
     * Create all database tables
     */
    public static function create_tables() {
        global $wpdb;
        
        $charset_collate = $wpdb->get_charset_collate();
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        
        // Fee Plans Table
        $table_fee_plans = $wpdb->prefix . 'tailmed_fee_plans';
        $sql_fee_plans = "CREATE TABLE $table_fee_plans (
            id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            name varchar(255) NOT NULL,
            description text,
            base_price decimal(10,2) NOT NULL DEFAULT 0.00,
            duration_minutes int(11) NOT NULL DEFAULT 30,
            is_active tinyint(1) NOT NULL DEFAULT 1,
            sort_order int(11) NOT NULL DEFAULT 0,
            created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY is_active (is_active),
            KEY sort_order (sort_order)
        ) $charset_collate;";
        dbDelta($sql_fee_plans);
        
        // Referring Doctors Table
        $table_doctors = $wpdb->prefix . 'tailmed_doctors';
        $sql_doctors = "CREATE TABLE $table_doctors (
            id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            practice_name varchar(255) NOT NULL,
            contact_name varchar(255) NOT NULL,
            email varchar(255) NOT NULL,
            phone varchar(50),
            address text,
            postcode varchar(20),
            rcvs_number varchar(50),
            is_active tinyint(1) NOT NULL DEFAULT 1,
            notes text,
            created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY email (email),
            KEY is_active (is_active)
        ) $charset_collate;";
        dbDelta($sql_doctors);
        
        // Consultations Table
        $table_consults = $wpdb->prefix . 'tailmed_consultations';
        $sql_consults = "CREATE TABLE $table_consults (
            id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            booking_reference varchar(50) NOT NULL,
            fee_plan_id bigint(20) UNSIGNED NOT NULL,
            referring_doctor_id bigint(20) UNSIGNED,
            client_name varchar(255) NOT NULL,
            client_email varchar(255) NOT NULL,
            client_phone varchar(50),
            pet_name varchar(255) NOT NULL,
            pet_species varchar(100),
            pet_breed varchar(100),
            pet_age varchar(50),
            consultation_reason text,
            scheduled_datetime datetime NOT NULL,
            status varchar(50) NOT NULL DEFAULT 'pending',
            total_amount decimal(10,2) NOT NULL DEFAULT 0.00,
            discount_code varchar(50),
            discount_amount decimal(10,2) NOT NULL DEFAULT 0.00,
            final_amount decimal(10,2) NOT NULL DEFAULT 0.00,
            payment_status varchar(50) NOT NULL DEFAULT 'pending',
            payment_method varchar(50),
            notes text,
            created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY booking_reference (booking_reference),
            KEY fee_plan_id (fee_plan_id),
            KEY referring_doctor_id (referring_doctor_id),
            KEY client_email (client_email),
            KEY scheduled_datetime (scheduled_datetime),
            KEY status (status),
            KEY payment_status (payment_status)
        ) $charset_collate;";
        dbDelta($sql_consults);
        
        // Discount Codes Table
        $table_discounts = $wpdb->prefix . 'tailmed_discounts';
        $sql_discounts = "CREATE TABLE $table_discounts (
            id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            code varchar(50) NOT NULL,
            description text,
            discount_type varchar(20) NOT NULL DEFAULT 'percentage',
            discount_value decimal(10,2) NOT NULL DEFAULT 0.00,
            min_amount decimal(10,2) NOT NULL DEFAULT 0.00,
            max_uses int(11) NOT NULL DEFAULT 0,
            used_count int(11) NOT NULL DEFAULT 0,
            valid_from datetime,
            valid_until datetime,
            is_active tinyint(1) NOT NULL DEFAULT 1,
            created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY code (code),
            KEY is_active (is_active),
            KEY valid_from (valid_from),
            KEY valid_until (valid_until)
        ) $charset_collate;";
        dbDelta($sql_discounts);
        
        // Payments Table
        $table_payments = $wpdb->prefix . 'tailmed_payments';
        $sql_payments = "CREATE TABLE $table_payments (
            id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            consultation_id bigint(20) UNSIGNED NOT NULL,
            transaction_id varchar(255),
            payment_method varchar(50) NOT NULL,
            amount decimal(10,2) NOT NULL DEFAULT 0.00,
            currency varchar(10) NOT NULL DEFAULT 'GBP',
            status varchar(50) NOT NULL DEFAULT 'pending',
            gateway_response text,
            created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY consultation_id (consultation_id),
            KEY transaction_id (transaction_id),
            KEY status (status)
        ) $charset_collate;";
        dbDelta($sql_payments);
        
        // Update database version
        update_option('tailmed_db_version', TAILMED_VERSION);
    }
    
    /**
     * Drop all tables (for uninstall)
     */
    public static function drop_tables() {
        global $wpdb;
        
        $tables = array(
            $wpdb->prefix . 'tailmed_fee_plans',
            $wpdb->prefix . 'tailmed_doctors',
            $wpdb->prefix . 'tailmed_consultations',
            $wpdb->prefix . 'tailmed_discounts',
            $wpdb->prefix . 'tailmed_payments'
        );
        
        foreach ($tables as $table) {
            $wpdb->query("DROP TABLE IF EXISTS $table");
        }
        
        delete_option('tailmed_db_version');
    }
}
