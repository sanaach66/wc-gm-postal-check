<?php
/**
 * Plugin Name: Postal Check for WooCommerce
 * Description: Adds postal code validation on cart page before checkout
 * Version: 1.1.0
 * Author: Sana Ullah
 * WC requires at least: 3.0
 * WC tested up to: 8.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('POSTAL_CHECK_VERSION', '1.1.0');
define('POSTAL_CHECK_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('POSTAL_CHECK_PLUGIN_URL', plugin_dir_url(__FILE__));

class Postal_Check_WC {
    
    // Allowed postal codes (hardcoded array - modify as needed)
    private $allowed_postal_codes = array(
    '2126', '2145', '2145', '2145', '2146', '2147', '2147', '2148', '2148', '2148',
    '2150', '2151', '2152', '2153', '2153', '2154', '2155', '2155', '2155',
    '2167', '2168', '2168', '2168', '2168', '2168', '2168', '2168',
    '2170', '2170', '2170', '2170', '2170', '2170', '2170', '2170',
    '2171', '2171', '2171', '2171', '2171', '2171',
    '2173', '2173', '2174', '2178', '2179', '2179',
    '2556', '2557', '2557', '2558', '2558', '2559',
    '2560', '2560', '2560', '2560', '2560', '2560', '2560', '2560', '2560',
    '2564', '2564', '2565', '2565',
    '2566', '2566', '2566', '2566', '2566', '2566',
    '2567', '2567', '2567', '2567',
    '2570', '2570', '2570', '2570', '2570', '2570', '2570', '2570', '2570', '2570',
    '2745', '2747', '2750', '2750',
    '2751', '2751', '2751',
    '2762', '2762', '2762',
    '2763', '2763',
    '2765', '2765', '2765', '2765', '2765',
    '2766',
    '2767', '2767',
    '2768', '2768', '2768',
    '2769'
);
    // private $allowed_postal_codes = array(
    //     '10001', '10002', '10003', '10004', '10005',
    //     '20001', '20002', '20003', '30001', '30002',
    //     '40001', '40002', '50001', '50002', '60001'
    // );
    
    public function __construct() {
        add_action('plugins_loaded', array($this, 'init'));
    }
    
    public function init() {
        // Check if WooCommerce is active
        if (!class_exists('WooCommerce')) {
            add_action('admin_notices', array($this, 'woocommerce_missing_notice'));
            return;
        }
        
        // Initialize plugin hooks
        $this->init_hooks();
    }
    
    private function init_hooks() {
        // Enqueue scripts and styles
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        
        // Add postal code input to cart page
        add_action('woocommerce_before_cart_totals', array($this, 'add_postal_code_field'));
        
        // Register AJAX handlers
        add_action('wp_ajax_validate_postal_code', array($this, 'validate_postal_code_ajax'));
        add_action('wp_ajax_nopriv_validate_postal_code', array($this, 'validate_postal_code_ajax'));
        
        // Validate before checkout
        add_action('woocommerce_before_checkout_process', array($this, 'validate_checkout_postal_code'));
        
        // Store validated postal code in session
        add_action('wp_ajax_store_valid_postal_code', array($this, 'store_valid_postal_code_ajax'));
        add_action('wp_ajax_nopriv_store_valid_postal_code', array($this, 'store_valid_postal_code_ajax'));
        
        // Admin menu and settings
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_init', array($this, 'register_settings'));
        add_action('admin_enqueue_scripts', array($this, 'admin_enqueue_scripts'));
        
        // AJAX handlers for admin
        add_action('wp_ajax_add_postal_code', array($this, 'admin_add_postal_code'));
        add_action('wp_ajax_remove_postal_code', array($this, 'admin_remove_postal_code'));
        add_action('wp_ajax_import_postal_codes', array($this, 'admin_import_postal_codes'));
    }
    
    public function woocommerce_missing_notice() {
        ?>
        <div class="error notice">
            <p><?php _e('Postal Check for WooCommerce requires WooCommerce to be installed and active.', 'postal-check'); ?></p>
        </div>
        <?php
    }
    
    public function enqueue_scripts() {
        // Only load on cart page
        if (!is_cart()) {
            return;
        }
        
        // Enqueue JavaScript file
        wp_enqueue_script(
            'postal-check-js',
            POSTAL_CHECK_PLUGIN_URL . 'assets/postal-check.js',
            array(),
            POSTAL_CHECK_VERSION,
            true
        );
        
        // Localize script for AJAX
        wp_localize_script('postal-check-js', 'postalCheckAjax', array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('postal-check-nonce'),
            'messages' => array(
                'valid' => __('Congratulations! You can proceed to checkout', 'postal-check'),
                'invalid' => __('Sorry! We do not cover your area', 'postal-check'),
                'empty' => __('Please enter a postal code', 'postal-check')
            )
        ));
    }
    
    public function add_postal_code_field() {
        ?>
        <div class="postal-check-container" style="margin-bottom: 20px;">
            <h3><?php _e('Check Delivery Area', 'postal-check'); ?></h3>
            <p><?php _e('Enter your postal code to check if we deliver to your area:', 'postal-check'); ?></p>
            
            <div class="postal-check-form">
                <div style="display: flex; gap: 10px; margin-bottom: 10px;">
                    <input type="text" 
                           id="postal-code-input" 
                           name="postal_code" 
                           placeholder="<?php _e('Enter postal code', 'postal-check'); ?>"
                           style="flex: 1; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                    <button type="button" 
                            id="postal-code-check" 
                            style="padding: 8px 16px; background-color: #0073aa; color: white; border: none; border-radius: 4px; cursor: pointer;">
                        <?php _e('Check', 'postal-check'); ?>
                    </button>
                </div>
                <div id="postal-code-message" style="margin-top: 10px; padding: 10px; border-radius: 4px; display: none;"></div>
            </div>
        </div>
        
        <script>
        // Disable checkout button initially
        document.addEventListener('DOMContentLoaded', function() {
            var checkoutBtn = document.querySelector('.checkout-button');
            if (checkoutBtn) {
                checkoutBtn.disabled = true;
                checkoutBtn.style.opacity = '0.5';
                checkoutBtn.style.cursor = 'not-allowed';
            }
        });
        </script>
        <?php
    }
    
    public function validate_postal_code_ajax() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'postal-check-nonce')) {
            wp_die('Security check failed');
        }
        
        // Get and sanitize postal code
        $postal_code = isset($_POST['postal_code']) ? sanitize_text_field($_POST['postal_code']) : '';
        
        if (empty($postal_code)) {
            wp_send_json_error(array('message' => __('Please enter a postal code', 'postal-check')));
        }
        
        // Validate postal code
        $is_valid = $this->validate_postal_code($postal_code);
        
        if ($is_valid) {
            // Store in session
            WC()->session->set('validated_postal_code', $postal_code);
            wp_send_json_success(array(
                'message' => __('Congratulations! You can proceed to checkout', 'postal-check'),
                'valid' => true
            ));
        } else {
            // Clear from session
            WC()->session->set('validated_postal_code', null);
            wp_send_json_error(array(
                'message' => __('Sorry! We do not cover your area', 'postal-check'),
                'valid' => false
            ));
        }
    }
    
    private function validate_postal_code($postal_code) {
        // Remove any whitespace and convert to uppercase
        $postal_code = strtoupper(trim($postal_code));
        
        // Get allowed postal codes from database
        $allowed_codes = $this->get_allowed_postal_codes();
        
        // Check if postal code is in allowed list
        return in_array($postal_code, $allowed_codes);
    }
    
    public function store_valid_postal_code_ajax() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'postal-check-nonce')) {
            wp_die('Security check failed');
        }
        
        $postal_code = isset($_POST['postal_code']) ? sanitize_text_field($_POST['postal_code']) : '';
        
        if ($this->validate_postal_code($postal_code)) {
            WC()->session->set('validated_postal_code', $postal_code);
            wp_send_json_success();
        } else {
            wp_send_json_error();
        }
    }
    
    public function validate_checkout_postal_code() {
        // Check if postal code has been validated
        $validated_postal_code = WC()->session->get('validated_postal_code');
        
        if (empty($validated_postal_code) || !$this->validate_postal_code($validated_postal_code)) {
            // Add error notice
            wc_add_notice(__('Please validate your postal code on the cart page before proceeding to checkout.', 'postal-check'), 'error');
            
            // Redirect back to cart
            wp_redirect(wc_get_cart_url());
            exit;
        }
    }
    
    // Method to get current allowed postal codes from database
    public function get_allowed_postal_codes() {
        $saved_codes = get_option('postal_check_allowed_codes', '');
        
        // If no codes saved, use default hardcoded codes for backward compatibility
        if (empty($saved_codes)) {
            return $this->allowed_postal_codes;
        }
        
        // Parse saved codes (stored as comma-separated string)
        $codes_array = explode(',', $saved_codes);
        $codes_array = array_map('trim', $codes_array);
        $codes_array = array_map('strtoupper', $codes_array);
        $codes_array = array_filter($codes_array); // Remove empty values
        
        return $codes_array;
    }
    
    // Admin menu setup
    public function add_admin_menu() {
        add_submenu_page(
            'woocommerce',
            __('Postal Check Settings', 'postal-check'),
            __('Postal Check', 'postal-check'),
            'manage_options',
            'postal-check-settings',
            array($this, 'admin_settings_page')
        );
    }
    
    // Register settings
    public function register_settings() {
        register_setting('postal_check_settings', 'postal_check_allowed_codes');
    }
    
    // Enqueue admin scripts
    public function admin_enqueue_scripts($hook) {
        if ('woocommerce_page_postal-check-settings' !== $hook) {
            return;
        }
        
        wp_enqueue_script('postal-check-admin', POSTAL_CHECK_PLUGIN_URL . 'assets/admin.js', array('jquery'), POSTAL_CHECK_VERSION, true);
        wp_localize_script('postal-check-admin', 'postalCheckAdmin', array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('postal-check-admin-nonce'),
            'messages' => array(
                'confirm_delete' => __('Are you sure you want to remove this postal code?', 'postal-check'),
                'added' => __('Postal code added successfully!', 'postal-check'),
                'removed' => __('Postal code removed successfully!', 'postal-check'),
                'imported' => __('Postal codes imported successfully!', 'postal-check'),
                'error' => __('An error occurred. Please try again.', 'postal-check')
            )
        ));
    }
    
    // Admin settings page
    public function admin_settings_page() {
        if (!current_user_can('manage_options')) {
            return;
        }
        
        $allowed_codes = $this->get_allowed_postal_codes();
        ?>
        <div class="wrap">
            <h1><?php _e('Postal Check Settings', 'postal-check'); ?></h1>
            
            <div class="postal-check-admin-wrapper">
                <div class="postal-check-section">
                    <h2><?php _e('Add Postal Code', 'postal-check'); ?></h2>
                    <div class="postal-check-add-form">
                        <input type="text" id="new-postal-code" placeholder="<?php _e('Enter postal code', 'postal-check'); ?>" class="regular-text">
                        <button type="button" id="add-postal-code" class="button button-primary"><?php _e('Add Postal Code', 'postal-check'); ?></button>
                    </div>
                </div>
                
                <div class="postal-check-section">
                    <h2><?php _e('Import Multiple Postal Codes', 'postal-check'); ?></h2>
                    <p><?php _e('Enter multiple postal codes separated by commas or new lines:', 'postal-check'); ?></p>
                    <textarea id="import-postal-codes" rows="5" class="large-text" placeholder="<?php _e('10001, 10002, 10003\nor\n10001\n10002\n10003', 'postal-check'); ?>"></textarea>
                    <br><br>
                    <button type="button" id="import-postal-codes-btn" class="button button-secondary"><?php _e('Import Postal Codes', 'postal-check'); ?></button>
                </div>
                
                <div class="postal-check-section">
                    <h2><?php _e('Current Postal Codes', 'postal-check'); ?> <span class="count">(<?php echo count($allowed_codes); ?>)</span></h2>
                    <div class="postal-codes-list">
                        <?php if (!empty($allowed_codes)): ?>
                            <div class="postal-codes-grid">
                                <?php foreach ($allowed_codes as $code): ?>
                                    <div class="postal-code-item">
                                        <span class="code"><?php echo esc_html($code); ?></span>
                                        <button type="button" class="button button-small remove-postal-code" data-code="<?php echo esc_attr($code); ?>">
                                            <?php _e('Remove', 'postal-check'); ?>
                                        </button>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p><?php _e('No postal codes configured yet. Add some above to get started.', 'postal-check'); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="postal-check-section">
                    <h2><?php _e('Export Postal Codes', 'postal-check'); ?></h2>
                    <p><?php _e('Export your postal codes as a comma-separated list:', 'postal-check'); ?></p>
                    <textarea id="export-postal-codes" rows="5" class="large-text" readonly><?php echo esc_html(implode(', ', $allowed_codes)); ?></textarea>
                    <br><br>
                    <button type="button" id="copy-export" class="button button-secondary"><?php _e('Copy to Clipboard', 'postal-check'); ?></button>
                </div>
            </div>
            
            <style>
            .postal-check-admin-wrapper {
                max-width: 800px;
                margin-top: 20px;
            }
            .postal-check-section {
                background: #fff;
                border: 1px solid #ccd0d4;
                padding: 20px;
                margin-bottom: 20px;
                border-radius: 4px;
            }
            .postal-check-add-form {
                display: flex;
                gap: 10px;
                align-items: center;
                flex-wrap: wrap;
            }
            .postal-codes-grid {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
                gap: 10px;
                margin-top: 15px;
            }
            .postal-code-item {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 8px 12px;
                background: #f8f9f9;
                border: 1px solid #ddd;
                border-radius: 4px;
            }
            .postal-code-item .code {
                font-weight: 600;
                font-family: monospace;
            }
            .count {
                color: #666;
                font-weight: normal;
                font-size: 14px;
            }
            .notice {
                margin: 15px 0;
                padding: 10px 15px;
                border-radius: 4px;
            }
            .notice.success {
                background: #d4edda;
                border: 1px solid #c3e6cb;
                color: #155724;
            }
            .notice.error {
                background: #f8d7da;
                border: 1px solid #f5c6cb;
                color: #721c24;
            }
            </style>
        </div>
        <?php
    }
    
    // AJAX: Add postal code
    public function admin_add_postal_code() {
        if (!current_user_can('manage_options') || !wp_verify_nonce($_POST['nonce'], 'postal-check-admin-nonce')) {
            wp_die('Security check failed');
        }
        
        $postal_code = sanitize_text_field($_POST['postal_code']);
        $postal_code = strtoupper(trim($postal_code));
        
        if (empty($postal_code)) {
            wp_send_json_error(array('message' => __('Please enter a valid postal code', 'postal-check')));
        }
        
        $current_codes = $this->get_allowed_postal_codes();
        
        if (in_array($postal_code, $current_codes)) {
            wp_send_json_error(array('message' => __('This postal code already exists', 'postal-check')));
        }
        
        $current_codes[] = $postal_code;
        $this->save_postal_codes($current_codes);
        
        wp_send_json_success(array(
            'message' => __('Postal code added successfully!', 'postal-check'),
            'code' => $postal_code,
            'total' => count($current_codes)
        ));
    }
    
    // AJAX: Remove postal code
    public function admin_remove_postal_code() {
        if (!current_user_can('manage_options') || !wp_verify_nonce($_POST['nonce'], 'postal-check-admin-nonce')) {
            wp_die('Security check failed');
        }
        
        $postal_code = sanitize_text_field($_POST['postal_code']);
        $postal_code = strtoupper(trim($postal_code));
        
        $current_codes = $this->get_allowed_postal_codes();
        $key = array_search($postal_code, $current_codes);
        
        if ($key !== false) {
            unset($current_codes[$key]);
            $this->save_postal_codes($current_codes);
            wp_send_json_success(array(
                'message' => __('Postal code removed successfully!', 'postal-check'),
                'total' => count($current_codes)
            ));
        } else {
            wp_send_json_error(array('message' => __('Postal code not found', 'postal-check')));
        }
    }
    
    // AJAX: Import postal codes
    public function admin_import_postal_codes() {
        if (!current_user_can('manage_options') || !wp_verify_nonce($_POST['nonce'], 'postal-check-admin-nonce')) {
            wp_die('Security check failed');
        }
        
        $postal_codes_text = sanitize_textarea_field($_POST['postal_codes']);
        
        if (empty($postal_codes_text)) {
            wp_send_json_error(array('message' => __('Please enter postal codes to import', 'postal-check')));
        }
        
        // Parse postal codes (comma or newline separated)
        $new_codes = preg_split('/[\r\n,]+/', $postal_codes_text);
        $new_codes = array_map('trim', $new_codes);
        $new_codes = array_map('strtoupper', $new_codes);
        $new_codes = array_filter($new_codes);
        
        if (empty($new_codes)) {
            wp_send_json_error(array('message' => __('No valid postal codes found', 'postal-check')));
        }
        
        $current_codes = $this->get_allowed_postal_codes();
        $added_count = 0;
        
        foreach ($new_codes as $code) {
            if (!in_array($code, $current_codes)) {
                $current_codes[] = $code;
                $added_count++;
            }
        }
        
        $this->save_postal_codes($current_codes);
        
        wp_send_json_success(array(
            'message' => sprintf(__('Successfully imported %d postal codes!', 'postal-check'), $added_count),
            'total' => count($current_codes),
            'added' => $added_count
        ));
    }
    
    // Save postal codes to database
    private function save_postal_codes($codes) {
        $codes_string = implode(',', $codes);
        update_option('postal_check_allowed_codes', $codes_string);
    }
}

// Initialize the plugin
new Postal_Check_WC();
