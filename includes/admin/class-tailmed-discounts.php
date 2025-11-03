<?php
/**
 * Discount Codes Admin Module
 */

if (!defined('ABSPATH')) {
    exit;
}

class Tailmed_Discounts {
    
    /**
     * Render discounts page
     */
    public static function render_page() {
        global $wpdb;
        
        // Handle form submissions
        if (isset($_POST['tailmed_discount_submit'])) {
            check_admin_referer('tailmed_discount_action', 'tailmed_discount_nonce');
            self::save_discount();
        }
        
        if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
            check_admin_referer('tailmed_delete_discount_' . $_GET['id']);
            self::delete_discount($_GET['id']);
        }
        
        // Get all discounts
        $discounts = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}tailmed_discounts ORDER BY created_at DESC");
        
        // Check if editing
        $editing = false;
        $edit_discount = null;
        if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
            $editing = true;
            $edit_discount = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$wpdb->prefix}tailmed_discounts WHERE id = %d", $_GET['id']));
        }
        
        ?>
        <div class="wrap">
            <h1><?php _e('Discount Codes', 'tailmed'); ?></h1>
            
            <div class="tailmed-admin-layout">
                <div class="tailmed-admin-form">
                    <h2><?php echo $editing ? __('Edit Discount Code', 'tailmed') : __('Add New Discount Code', 'tailmed'); ?></h2>
                    
                    <form method="post" action="">
                        <?php wp_nonce_field('tailmed_discount_action', 'tailmed_discount_nonce'); ?>
                        
                        <?php if ($editing) : ?>
                            <input type="hidden" name="discount_id" value="<?php echo esc_attr($edit_discount->id); ?>">
                        <?php endif; ?>
                        
                        <table class="form-table">
                            <tr>
                                <th scope="row">
                                    <label for="code"><?php _e('Discount Code', 'tailmed'); ?> *</label>
                                </th>
                                <td>
                                    <input type="text" id="code" name="code" class="regular-text" 
                                           value="<?php echo $editing ? esc_attr($edit_discount->code) : ''; ?>" 
                                           style="text-transform: uppercase;" required>
                                    <p class="description"><?php _e('Enter a unique code (e.g., SAVE10, WELCOME)', 'tailmed'); ?></p>
                                </td>
                            </tr>
                            
                            <tr>
                                <th scope="row">
                                    <label for="description"><?php _e('Description', 'tailmed'); ?></label>
                                </th>
                                <td>
                                    <textarea id="description" name="description" rows="3" class="large-text"><?php echo $editing ? esc_textarea($edit_discount->description) : ''; ?></textarea>
                                </td>
                            </tr>
                            
                            <tr>
                                <th scope="row">
                                    <label for="discount_type"><?php _e('Discount Type', 'tailmed'); ?> *</label>
                                </th>
                                <td>
                                    <select id="discount_type" name="discount_type" required>
                                        <option value="percentage" <?php selected($editing ? $edit_discount->discount_type : 'percentage', 'percentage'); ?>><?php _e('Percentage', 'tailmed'); ?></option>
                                        <option value="fixed" <?php selected($editing ? $edit_discount->discount_type : '', 'fixed'); ?>><?php _e('Fixed Amount', 'tailmed'); ?></option>
                                    </select>
                                </td>
                            </tr>
                            
                            <tr>
                                <th scope="row">
                                    <label for="discount_value"><?php _e('Discount Value', 'tailmed'); ?> *</label>
                                </th>
                                <td>
                                    <input type="number" id="discount_value" name="discount_value" step="0.01" min="0" 
                                           value="<?php echo $editing ? esc_attr($edit_discount->discount_value) : '0.00'; ?>" required>
                                    <p class="description"><?php _e('Enter percentage (e.g., 10 for 10%) or fixed amount', 'tailmed'); ?></p>
                                </td>
                            </tr>
                            
                            <tr>
                                <th scope="row">
                                    <label for="min_amount"><?php _e('Minimum Amount', 'tailmed'); ?></label>
                                </th>
                                <td>
                                    <input type="number" id="min_amount" name="min_amount" step="0.01" min="0" 
                                           value="<?php echo $editing ? esc_attr($edit_discount->min_amount) : '0.00'; ?>">
                                    <p class="description"><?php _e('Minimum order amount required (0 for no minimum)', 'tailmed'); ?></p>
                                </td>
                            </tr>
                            
                            <tr>
                                <th scope="row">
                                    <label for="max_uses"><?php _e('Maximum Uses', 'tailmed'); ?></label>
                                </th>
                                <td>
                                    <input type="number" id="max_uses" name="max_uses" min="0" 
                                           value="<?php echo $editing ? esc_attr($edit_discount->max_uses) : '0'; ?>">
                                    <p class="description"><?php _e('Maximum number of times this code can be used (0 for unlimited)', 'tailmed'); ?></p>
                                </td>
                            </tr>
                            
                            <tr>
                                <th scope="row">
                                    <label for="valid_from"><?php _e('Valid From', 'tailmed'); ?></label>
                                </th>
                                <td>
                                    <input type="datetime-local" id="valid_from" name="valid_from" 
                                           value="<?php echo $editing && $edit_discount->valid_from ? date('Y-m-d\TH:i', strtotime($edit_discount->valid_from)) : ''; ?>">
                                </td>
                            </tr>
                            
                            <tr>
                                <th scope="row">
                                    <label for="valid_until"><?php _e('Valid Until', 'tailmed'); ?></label>
                                </th>
                                <td>
                                    <input type="datetime-local" id="valid_until" name="valid_until" 
                                           value="<?php echo $editing && $edit_discount->valid_until ? date('Y-m-d\TH:i', strtotime($edit_discount->valid_until)) : ''; ?>">
                                </td>
                            </tr>
                            
                            <tr>
                                <th scope="row">
                                    <label for="is_active"><?php _e('Active', 'tailmed'); ?></label>
                                </th>
                                <td>
                                    <input type="checkbox" id="is_active" name="is_active" value="1" 
                                           <?php checked($editing ? $edit_discount->is_active : 1, 1); ?>>
                                    <label for="is_active"><?php _e('Enable this discount code', 'tailmed'); ?></label>
                                </td>
                            </tr>
                        </table>
                        
                        <p class="submit">
                            <input type="submit" name="tailmed_discount_submit" class="button button-primary" 
                                   value="<?php echo $editing ? __('Update Discount', 'tailmed') : __('Add Discount', 'tailmed'); ?>">
                            <?php if ($editing) : ?>
                                <a href="<?php echo admin_url('admin.php?page=tailmed-discounts'); ?>" class="button"><?php _e('Cancel', 'tailmed'); ?></a>
                            <?php endif; ?>
                        </p>
                    </form>
                </div>
                
                <div class="tailmed-admin-list">
                    <h2><?php _e('Existing Discount Codes', 'tailmed'); ?></h2>
                    
                    <?php if (empty($discounts)) : ?>
                        <p><?php _e('No discount codes found. Add your first discount code above.', 'tailmed'); ?></p>
                    <?php else : ?>
                        <table class="wp-list-table widefat fixed striped">
                            <thead>
                                <tr>
                                    <th><?php _e('Code', 'tailmed'); ?></th>
                                    <th><?php _e('Type', 'tailmed'); ?></th>
                                    <th><?php _e('Value', 'tailmed'); ?></th>
                                    <th><?php _e('Usage', 'tailmed'); ?></th>
                                    <th><?php _e('Valid Until', 'tailmed'); ?></th>
                                    <th><?php _e('Status', 'tailmed'); ?></th>
                                    <th><?php _e('Actions', 'tailmed'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($discounts as $discount) : ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo esc_html($discount->code); ?></strong>
                                            <?php if ($discount->description) : ?>
                                                <br><small><?php echo esc_html($discount->description); ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo ucfirst($discount->discount_type); ?></td>
                                        <td>
                                            <?php 
                                            if ($discount->discount_type === 'percentage') {
                                                echo esc_html($discount->discount_value) . '%';
                                            } else {
                                                echo get_option('tailmed_currency', 'GBP') . ' ' . number_format($discount->discount_value, 2);
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <?php 
                                            echo esc_html($discount->used_count);
                                            if ($discount->max_uses > 0) {
                                                echo ' / ' . esc_html($discount->max_uses);
                                            } else {
                                                echo ' / ' . __('Unlimited', 'tailmed');
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <?php 
                                            if ($discount->valid_until) {
                                                echo date_i18n(get_option('date_format'), strtotime($discount->valid_until));
                                            } else {
                                                echo __('No expiry', 'tailmed');
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <?php if ($discount->is_active) : ?>
                                                <span class="tailmed-status-active"><?php _e('Active', 'tailmed'); ?></span>
                                            <?php else : ?>
                                                <span class="tailmed-status-inactive"><?php _e('Inactive', 'tailmed'); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="<?php echo admin_url('admin.php?page=tailmed-discounts&action=edit&id=' . $discount->id); ?>" class="button button-small"><?php _e('Edit', 'tailmed'); ?></a>
                                            <a href="<?php echo wp_nonce_url(admin_url('admin.php?page=tailmed-discounts&action=delete&id=' . $discount->id), 'tailmed_delete_discount_' . $discount->id); ?>" 
                                               class="button button-small" 
                                               onclick="return confirm('<?php _e('Are you sure you want to delete this discount code?', 'tailmed'); ?>');"><?php _e('Delete', 'tailmed'); ?></a>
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
     * Save discount
     */
    private static function save_discount() {
        global $wpdb;
        
        $data = array(
            'code' => strtoupper(sanitize_text_field($_POST['code'])),
            'description' => sanitize_textarea_field($_POST['description']),
            'discount_type' => sanitize_text_field($_POST['discount_type']),
            'discount_value' => floatval($_POST['discount_value']),
            'min_amount' => floatval($_POST['min_amount']),
            'max_uses' => intval($_POST['max_uses']),
            'valid_from' => !empty($_POST['valid_from']) ? date('Y-m-d H:i:s', strtotime($_POST['valid_from'])) : null,
            'valid_until' => !empty($_POST['valid_until']) ? date('Y-m-d H:i:s', strtotime($_POST['valid_until'])) : null,
            'is_active' => isset($_POST['is_active']) ? 1 : 0
        );
        
        if (isset($_POST['discount_id']) && !empty($_POST['discount_id'])) {
            // Update existing
            $wpdb->update(
                $wpdb->prefix . 'tailmed_discounts',
                $data,
                array('id' => intval($_POST['discount_id'])),
                array('%s', '%s', '%s', '%f', '%f', '%d', '%s', '%s', '%d'),
                array('%d')
            );
            
            echo '<div class="notice notice-success"><p>' . __('Discount code updated successfully.', 'tailmed') . '</p></div>';
        } else {
            // Insert new
            $wpdb->insert(
                $wpdb->prefix . 'tailmed_discounts',
                $data,
                array('%s', '%s', '%s', '%f', '%f', '%d', '%s', '%s', '%d')
            );
            
            echo '<div class="notice notice-success"><p>' . __('Discount code added successfully.', 'tailmed') . '</p></div>';
        }
    }
    
    /**
     * Delete discount
     */
    private static function delete_discount($id) {
        global $wpdb;
        
        $wpdb->delete(
            $wpdb->prefix . 'tailmed_discounts',
            array('id' => intval($id)),
            array('%d')
        );
        
        echo '<div class="notice notice-success"><p>' . __('Discount code deleted successfully.', 'tailmed') . '</p></div>';
    }
}
