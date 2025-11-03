<?php
/**
 * Referring Doctors Admin Module
 */

if (!defined('ABSPATH')) {
    exit;
}

class Tailmed_Doctors {
    
    /**
     * Render doctors page
     */
    public static function render_page() {
        global $wpdb;
        
        // Handle form submissions
        if (isset($_POST['tailmed_doctor_submit'])) {
            check_admin_referer('tailmed_doctor_action', 'tailmed_doctor_nonce');
            self::save_doctor();
        }
        
        if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
            check_admin_referer('tailmed_delete_doctor_' . $_GET['id']);
            self::delete_doctor($_GET['id']);
        }
        
        // Get all doctors
        $doctors = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}tailmed_doctors ORDER BY practice_name ASC");
        
        // Check if editing
        $editing = false;
        $edit_doctor = null;
        if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
            $editing = true;
            $edit_doctor = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$wpdb->prefix}tailmed_doctors WHERE id = %d", $_GET['id']));
        }
        
        ?>
        <div class="wrap">
            <h1><?php _e('Referring Doctors', 'tailmed'); ?></h1>
            
            <div class="tailmed-admin-layout">
                <div class="tailmed-admin-form">
                    <h2><?php echo $editing ? __('Edit Referring Doctor', 'tailmed') : __('Add New Referring Doctor', 'tailmed'); ?></h2>
                    
                    <form method="post" action="">
                        <?php wp_nonce_field('tailmed_doctor_action', 'tailmed_doctor_nonce'); ?>
                        
                        <?php if ($editing) : ?>
                            <input type="hidden" name="doctor_id" value="<?php echo esc_attr($edit_doctor->id); ?>">
                        <?php endif; ?>
                        
                        <table class="form-table">
                            <tr>
                                <th scope="row">
                                    <label for="practice_name"><?php _e('Practice Name', 'tailmed'); ?> *</label>
                                </th>
                                <td>
                                    <input type="text" id="practice_name" name="practice_name" class="regular-text" 
                                           value="<?php echo $editing ? esc_attr($edit_doctor->practice_name) : ''; ?>" required>
                                </td>
                            </tr>
                            
                            <tr>
                                <th scope="row">
                                    <label for="contact_name"><?php _e('Contact Name', 'tailmed'); ?> *</label>
                                </th>
                                <td>
                                    <input type="text" id="contact_name" name="contact_name" class="regular-text" 
                                           value="<?php echo $editing ? esc_attr($edit_doctor->contact_name) : ''; ?>" required>
                                </td>
                            </tr>
                            
                            <tr>
                                <th scope="row">
                                    <label for="email"><?php _e('Email', 'tailmed'); ?> *</label>
                                </th>
                                <td>
                                    <input type="email" id="email" name="email" class="regular-text" 
                                           value="<?php echo $editing ? esc_attr($edit_doctor->email) : ''; ?>" required>
                                </td>
                            </tr>
                            
                            <tr>
                                <th scope="row">
                                    <label for="phone"><?php _e('Phone', 'tailmed'); ?></label>
                                </th>
                                <td>
                                    <input type="tel" id="phone" name="phone" class="regular-text" 
                                           value="<?php echo $editing ? esc_attr($edit_doctor->phone) : ''; ?>">
                                </td>
                            </tr>
                            
                            <tr>
                                <th scope="row">
                                    <label for="address"><?php _e('Address', 'tailmed'); ?></label>
                                </th>
                                <td>
                                    <textarea id="address" name="address" rows="3" class="large-text"><?php echo $editing ? esc_textarea($edit_doctor->address) : ''; ?></textarea>
                                </td>
                            </tr>
                            
                            <tr>
                                <th scope="row">
                                    <label for="postcode"><?php _e('Postcode', 'tailmed'); ?></label>
                                </th>
                                <td>
                                    <input type="text" id="postcode" name="postcode" class="regular-text" 
                                           value="<?php echo $editing ? esc_attr($edit_doctor->postcode) : ''; ?>">
                                </td>
                            </tr>
                            
                            <tr>
                                <th scope="row">
                                    <label for="rcvs_number"><?php _e('RCVS Number', 'tailmed'); ?></label>
                                </th>
                                <td>
                                    <input type="text" id="rcvs_number" name="rcvs_number" class="regular-text" 
                                           value="<?php echo $editing ? esc_attr($edit_doctor->rcvs_number) : ''; ?>">
                                    <p class="description"><?php _e('Royal College of Veterinary Surgeons registration number', 'tailmed'); ?></p>
                                </td>
                            </tr>
                            
                            <tr>
                                <th scope="row">
                                    <label for="notes"><?php _e('Notes', 'tailmed'); ?></label>
                                </th>
                                <td>
                                    <textarea id="notes" name="notes" rows="4" class="large-text"><?php echo $editing ? esc_textarea($edit_doctor->notes) : ''; ?></textarea>
                                </td>
                            </tr>
                            
                            <tr>
                                <th scope="row">
                                    <label for="is_active"><?php _e('Active', 'tailmed'); ?></label>
                                </th>
                                <td>
                                    <input type="checkbox" id="is_active" name="is_active" value="1" 
                                           <?php checked($editing ? $edit_doctor->is_active : 1, 1); ?>>
                                    <label for="is_active"><?php _e('Enable this referring doctor', 'tailmed'); ?></label>
                                </td>
                            </tr>
                        </table>
                        
                        <p class="submit">
                            <input type="submit" name="tailmed_doctor_submit" class="button button-primary" 
                                   value="<?php echo $editing ? __('Update Doctor', 'tailmed') : __('Add Doctor', 'tailmed'); ?>">
                            <?php if ($editing) : ?>
                                <a href="<?php echo admin_url('admin.php?page=tailmed-doctors'); ?>" class="button"><?php _e('Cancel', 'tailmed'); ?></a>
                            <?php endif; ?>
                        </p>
                    </form>
                </div>
                
                <div class="tailmed-admin-list">
                    <h2><?php _e('Existing Referring Doctors', 'tailmed'); ?></h2>
                    
                    <?php if (empty($doctors)) : ?>
                        <p><?php _e('No referring doctors found. Add your first referring doctor above.', 'tailmed'); ?></p>
                    <?php else : ?>
                        <table class="wp-list-table widefat fixed striped">
                            <thead>
                                <tr>
                                    <th><?php _e('Practice', 'tailmed'); ?></th>
                                    <th><?php _e('Contact', 'tailmed'); ?></th>
                                    <th><?php _e('Email', 'tailmed'); ?></th>
                                    <th><?php _e('Phone', 'tailmed'); ?></th>
                                    <th><?php _e('Status', 'tailmed'); ?></th>
                                    <th><?php _e('Actions', 'tailmed'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($doctors as $doctor) : ?>
                                    <tr>
                                        <td><strong><?php echo esc_html($doctor->practice_name); ?></strong></td>
                                        <td><?php echo esc_html($doctor->contact_name); ?></td>
                                        <td><?php echo esc_html($doctor->email); ?></td>
                                        <td><?php echo esc_html($doctor->phone); ?></td>
                                        <td>
                                            <?php if ($doctor->is_active) : ?>
                                                <span class="tailmed-status-active"><?php _e('Active', 'tailmed'); ?></span>
                                            <?php else : ?>
                                                <span class="tailmed-status-inactive"><?php _e('Inactive', 'tailmed'); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="<?php echo admin_url('admin.php?page=tailmed-doctors&action=edit&id=' . $doctor->id); ?>" class="button button-small"><?php _e('Edit', 'tailmed'); ?></a>
                                            <a href="<?php echo wp_nonce_url(admin_url('admin.php?page=tailmed-doctors&action=delete&id=' . $doctor->id), 'tailmed_delete_doctor_' . $doctor->id); ?>" 
                                               class="button button-small" 
                                               onclick="return confirm('<?php _e('Are you sure you want to delete this referring doctor?', 'tailmed'); ?>');"><?php _e('Delete', 'tailmed'); ?></a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php
    }
    
    /**
     * Save doctor
     */
    private static function save_doctor() {
        global $wpdb;
        
        $data = array(
            'practice_name' => sanitize_text_field($_POST['practice_name']),
            'contact_name' => sanitize_text_field($_POST['contact_name']),
            'email' => sanitize_email($_POST['email']),
            'phone' => sanitize_text_field($_POST['phone']),
            'address' => sanitize_textarea_field($_POST['address']),
            'postcode' => sanitize_text_field($_POST['postcode']),
            'rcvs_number' => sanitize_text_field($_POST['rcvs_number']),
            'notes' => sanitize_textarea_field($_POST['notes']),
            'is_active' => isset($_POST['is_active']) ? 1 : 0
        );
        
        if (isset($_POST['doctor_id']) && !empty($_POST['doctor_id'])) {
            // Update existing
            $wpdb->update(
                $wpdb->prefix . 'tailmed_doctors',
                $data,
                array('id' => intval($_POST['doctor_id'])),
                array('%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%d'),
                array('%d')
            );
            
            echo '<div class="notice notice-success"><p>' . __('Referring doctor updated successfully.', 'tailmed') . '</p></div>';
        } else {
            // Insert new
            $wpdb->insert(
                $wpdb->prefix . 'tailmed_doctors',
                $data,
                array('%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%d')
            );
            
            echo '<div class="notice notice-success"><p>' . __('Referring doctor added successfully.', 'tailmed') . '</p></div>';
        }
    }
    
    /**
     * Delete doctor
     */
    private static function delete_doctor($id) {
        global $wpdb;
        
        $wpdb->delete(
            $wpdb->prefix . 'tailmed_doctors',
            array('id' => intval($id)),
            array('%d')
        );
        
        echo '<div class="notice notice-success"><p>' . __('Referring doctor deleted successfully.', 'tailmed') . '</p></div>';
    }
}
