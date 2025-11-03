<?php
/**
 * Fee Plans Admin Module
 */

if (!defined('ABSPATH')) {
    exit;
}

class Tailmed_Fee_Plans {
    
    /**
     * Render fee plans page
     */
    public static function render_page() {
        global $wpdb;
        
        // Handle form submissions
        if (isset($_POST['tailmed_fee_plan_submit'])) {
            check_admin_referer('tailmed_fee_plan_action', 'tailmed_fee_plan_nonce');
            self::save_fee_plan();
        }
        
        if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
            check_admin_referer('tailmed_delete_fee_plan_' . $_GET['id']);
            self::delete_fee_plan($_GET['id']);
        }
        
        // Get all fee plans
        $fee_plans = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}tailmed_fee_plans ORDER BY sort_order ASC, name ASC");
        
        // Check if editing
        $editing = false;
        $edit_plan = null;
        if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
            $editing = true;
            $edit_plan = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$wpdb->prefix}tailmed_fee_plans WHERE id = %d", $_GET['id']));
        }
        
        ?>
        <div class="wrap">
            <h1><?php _e('Fee Plans', 'tailmed'); ?></h1>
            
            <div class="tailmed-admin-layout">
                <div class="tailmed-admin-form">
                    <h2><?php echo $editing ? __('Edit Fee Plan', 'tailmed') : __('Add New Fee Plan', 'tailmed'); ?></h2>
                    
                    <form method="post" action="">
                        <?php wp_nonce_field('tailmed_fee_plan_action', 'tailmed_fee_plan_nonce'); ?>
                        
                        <?php if ($editing) : ?>
                            <input type="hidden" name="fee_plan_id" value="<?php echo esc_attr($edit_plan->id); ?>">
                        <?php endif; ?>
                        
                        <table class="form-table">
                            <tr>
                                <th scope="row">
                                    <label for="name"><?php _e('Plan Name', 'tailmed'); ?> *</label>
                                </th>
                                <td>
                                    <input type="text" id="name" name="name" class="regular-text" 
                                           value="<?php echo $editing ? esc_attr($edit_plan->name) : ''; ?>" required>
                                </td>
                            </tr>
                            
                            <tr>
                                <th scope="row">
                                    <label for="description"><?php _e('Description', 'tailmed'); ?></label>
                                </th>
                                <td>
                                    <textarea id="description" name="description" rows="4" class="large-text"><?php echo $editing ? esc_textarea($edit_plan->description) : ''; ?></textarea>
                                </td>
                            </tr>
                            
                            <tr>
                                <th scope="row">
                                    <label for="base_price"><?php _e('Base Price', 'tailmed'); ?> *</label>
                                </th>
                                <td>
                                    <input type="number" id="base_price" name="base_price" step="0.01" min="0" 
                                           value="<?php echo $editing ? esc_attr($edit_plan->base_price) : '0.00'; ?>" required>
                                    <p class="description"><?php echo sprintf(__('Price in %s', 'tailmed'), get_option('tailmed_currency', 'GBP')); ?></p>
                                </td>
                            </tr>
                            
                            <tr>
                                <th scope="row">
                                    <label for="duration_minutes"><?php _e('Duration (minutes)', 'tailmed'); ?> *</label>
                                </th>
                                <td>
                                    <input type="number" id="duration_minutes" name="duration_minutes" min="5" step="5" 
                                           value="<?php echo $editing ? esc_attr($edit_plan->duration_minutes) : '30'; ?>" required>
                                </td>
                            </tr>
                            
                            <tr>
                                <th scope="row">
                                    <label for="sort_order"><?php _e('Sort Order', 'tailmed'); ?></label>
                                </th>
                                <td>
                                    <input type="number" id="sort_order" name="sort_order" min="0" 
                                           value="<?php echo $editing ? esc_attr($edit_plan->sort_order) : '0'; ?>">
                                    <p class="description"><?php _e('Lower numbers appear first', 'tailmed'); ?></p>
                                </td>
                            </tr>
                            
                            <tr>
                                <th scope="row">
                                    <label for="is_active"><?php _e('Active', 'tailmed'); ?></label>
                                </th>
                                <td>
                                    <input type="checkbox" id="is_active" name="is_active" value="1" 
                                           <?php checked($editing ? $edit_plan->is_active : 1, 1); ?>>
                                    <label for="is_active"><?php _e('Enable this fee plan', 'tailmed'); ?></label>
                                </td>
                            </tr>
                        </table>
                        
                        <p class="submit">
                            <input type="submit" name="tailmed_fee_plan_submit" class="button button-primary" 
                                   value="<?php echo $editing ? __('Update Fee Plan', 'tailmed') : __('Add Fee Plan', 'tailmed'); ?>">
                            <?php if ($editing) : ?>
                                <a href="<?php echo admin_url('admin.php?page=tailmed-fee-plans'); ?>" class="button"><?php _e('Cancel', 'tailmed'); ?></a>
                            <?php endif; ?>
                        </p>
                    </form>
                </div>
                
                <div class="tailmed-admin-list">
                    <h2><?php _e('Existing Fee Plans', 'tailmed'); ?></h2>
                    
                    <?php if (empty($fee_plans)) : ?>
                        <p><?php _e('No fee plans found. Add your first fee plan above.', 'tailmed'); ?></p>
                    <?php else : ?>
                        <table class="wp-list-table widefat fixed striped">
                            <thead>
                                <tr>
                                    <th><?php _e('Name', 'tailmed'); ?></th>
                                    <th><?php _e('Price', 'tailmed'); ?></th>
                                    <th><?php _e('Duration', 'tailmed'); ?></th>
                                    <th><?php _e('Status', 'tailmed'); ?></th>
                                    <th><?php _e('Actions', 'tailmed'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($fee_plans as $plan) : ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo esc_html($plan->name); ?></strong>
                                            <?php if ($plan->description) : ?>
                                                <br><small><?php echo esc_html($plan->description); ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo get_option('tailmed_currency', 'GBP') . ' ' . number_format($plan->base_price, 2); ?></td>
                                        <td><?php echo esc_html($plan->duration_minutes); ?> <?php _e('min', 'tailmed'); ?></td>
                                        <td>
                                            <?php if ($plan->is_active) : ?>
                                                <span class="tailmed-status-active"><?php _e('Active', 'tailmed'); ?></span>
                                            <?php else : ?>
                                                <span class="tailmed-status-inactive"><?php _e('Inactive', 'tailmed'); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="<?php echo admin_url('admin.php?page=tailmed-fee-plans&action=edit&id=' . $plan->id); ?>" class="button button-small"><?php _e('Edit', 'tailmed'); ?></a>
                                            <a href="<?php echo wp_nonce_url(admin_url('admin.php?page=tailmed-fee-plans&action=delete&id=' . $plan->id), 'tailmed_delete_fee_plan_' . $plan->id); ?>" 
                                               class="button button-small" 
                                               onclick="return confirm('<?php _e('Are you sure you want to delete this fee plan?', 'tailmed'); ?>');"><?php _e('Delete', 'tailmed'); ?></a>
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
     * Save fee plan
     */
    private static function save_fee_plan() {
        global $wpdb;
        
        $data = array(
            'name' => sanitize_text_field($_POST['name']),
            'description' => sanitize_textarea_field($_POST['description']),
            'base_price' => floatval($_POST['base_price']),
            'duration_minutes' => intval($_POST['duration_minutes']),
            'sort_order' => intval($_POST['sort_order']),
            'is_active' => isset($_POST['is_active']) ? 1 : 0
        );
        
        if (isset($_POST['fee_plan_id']) && !empty($_POST['fee_plan_id'])) {
            // Update existing
            $wpdb->update(
                $wpdb->prefix . 'tailmed_fee_plans',
                $data,
                array('id' => intval($_POST['fee_plan_id'])),
                array('%s', '%s', '%f', '%d', '%d', '%d'),
                array('%d')
            );
            
            echo '<div class="notice notice-success"><p>' . __('Fee plan updated successfully.', 'tailmed') . '</p></div>';
        } else {
            // Insert new
            $wpdb->insert(
                $wpdb->prefix . 'tailmed_fee_plans',
                $data,
                array('%s', '%s', '%f', '%d', '%d', '%d')
            );
            
            echo '<div class="notice notice-success"><p>' . __('Fee plan added successfully.', 'tailmed') . '</p></div>';
        }
    }
    
    /**
     * Delete fee plan
     */
    private static function delete_fee_plan($id) {
        global $wpdb;
        
        $wpdb->delete(
            $wpdb->prefix . 'tailmed_fee_plans',
            array('id' => intval($id)),
            array('%d')
        );
        
        echo '<div class="notice notice-success"><p>' . __('Fee plan deleted successfully.', 'tailmed') . '</p></div>';
    }
}
