<?php
/**
 * MonCash Payment Gateway for WooCommerce
 * 
 * @author David Jeudy
 */

if (!defined('ABSPATH')) {
    exit;
}

class MonCash_WC_Gateway extends WC_Payment_Gateway
{
    /**
     * Gateway properties
     */
    public $title;
    public $description;
    public $enabled;
    public $environment;
    public $client_id;
    public $client_secret;
    public $api_base_url;
    public $invoice_prefix;
    private $access_token_cache;

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->id = 'moncash';
        $this->method_title = 'MonCash';
        $this->order_button_text = __('Proceed to MonCash', 'moncash-woocommerce');
        $this->method_title = __('MonCash Payment Gateway (OAuth2)', 'moncash-woocommerce');
        $this->method_description = sprintf('Accept payments through Digicel MonCash using OAuth2 API. <a href="%1$s" target="_blank">Learn more</a> about MonCash.', 'https://mymoncashpay.com');
        $this->has_fields = true;
        $this->supports = array('products');
        
        if (class_exists('Automattic\WooCommerce\Blocks\Payments\Integrations\AbstractPaymentMethodType')) {
            $this->supports[] = 'blocks';
        }


        $this->init_form_fields();
        $this->init_settings();
        
        // Get setting values
        $this->title = $this->get_option('title');
        $this->description = $this->get_option('description');
        $this->enabled = $this->get_option('enabled');
        $this->environment = $this->get_option('environment');
        $this->client_id = $this->get_option('client_id');
        $this->client_secret = $this->get_option('client_secret');
        $this->invoice_prefix = $this->get_option('invoice_prefix');
        
        // Set API base URL based on environment
        $this->api_base_url = ($this->environment === 'sandbox') 
            ? 'https://sandbox.moncashbutton.digicelgroup.com/Api' 
            : 'https://moncashbutton.digicelgroup.com/Api';

        // Hooks
        add_action('admin_notices', array($this, 'admin_notices'));
        add_action('woocommerce_update_options_payment_gateways_' . $this->id, array($this, 'process_admin_options'));
        add_action('woocommerce_api_moncash_callback', array($this, 'webhook_handler'));
        add_action('init', array($this, 'handle_return'));
    }

    /**
     * Initialize Gateway Settings Form Fields
     */
    public function init_form_fields()
    {
        $this->form_fields = array(
            'enabled' => array(
                'title' => __('Enable/Disable', 'moncash-woocommerce'),
                'label' => __('Enable MonCash', 'moncash-woocommerce'),
                'type' => 'checkbox',
                'description' => __('Enable MonCash as a payment option on the checkout page.', 'moncash-woocommerce'),
                'default' => 'no',
            ),
            'title' => array(
                'title' => __('Title', 'moncash-woocommerce'),
                'type' => 'text',
                'description' => __('This controls the payment method title which the user sees during checkout.', 'moncash-woocommerce'),
                'default' => __('MonCash', 'moncash-woocommerce'),
            ),
            'description' => array(
                'title' => __('Description', 'moncash-woocommerce'),
                'type' => 'textarea',
                'description' => __('This controls the payment method description which the user sees during checkout.', 'moncash-woocommerce'),
                'default' => __('Pay securely with your Digicel MonCash account', 'moncash-woocommerce'),
            ),
            'environment' => array(
                'title' => __('Environment', 'moncash-woocommerce'),
                'type' => 'select',
                'options' => array(
                    'sandbox' => __('Sandbox', 'moncash-woocommerce'),
                    'production' => __('Production', 'moncash-woocommerce'),
                ),
                'default' => 'sandbox',
                'description' => __('Select the environment for MonCash API.', 'moncash-woocommerce'),
            ),
            'oauth2_info' => array(
                'title' => __('OAuth2 Credentials', 'moncash-woocommerce'),
                'type' => 'title',
                'description' => __('Enter your MonCash OAuth2 credentials. Contact MonCash support if you need OAuth2 credentials.', 'moncash-woocommerce'),
            ),
            'client_id' => array(
                'title' => __('Client ID', 'moncash-woocommerce'),
                'type' => 'text',
                'description' => __('Required: Enter your MonCash OAuth2 Client ID.', 'moncash-woocommerce'),
                'default' => '',
            ),
            'client_secret' => array(
                'title' => __('Client Secret', 'moncash-woocommerce'),
                'type' => 'password',
                'description' => __('Required: Enter your MonCash OAuth2 Client Secret.', 'moncash-woocommerce'),
                'default' => '',
            ),
            'invoice_prefix' => array(
                'title' => __('Invoice Prefix', 'moncash-woocommerce'),
                'type' => 'text',
                'description' => __('Please enter a prefix for your invoice numbers.', 'moncash-woocommerce'),
                'default' => 'WC_',
            ),
        );
    }

    /**
     * Admin Panel Options
     */
    public function admin_options()
    {
        ?>
        <h3>MonCash Payment Gateway (OAuth2)</h3>
        <h4>We Support: HTG (Haitian Gourde)</h4>
        <div style="background: #f0f8ff; padding: 15px; margin: 15px 0; border-left: 4px solid #0073aa;">
            <strong>OAuth2 Mode:</strong> This plugin uses the official MonCash OAuth2 API. 
            You need OAuth2 credentials (Client ID and Client Secret) from MonCash support.
        </div>
        <?php
        echo '<table class="form-table">';
        $this->generate_settings_html();
        echo '</table>';
    }

    /**
     * Payment form on checkout page
     */
    public function payment_fields()
    {
        if ($this->description) {
            echo wpautop(wptexturize($this->description));
        }
    }

    /**
     * Admin notices for configuration issues
     */
    public function admin_notices()
    {
        if ($this->enabled === 'yes') {
            if (empty($this->client_id) || empty($this->client_secret)) {
                echo '<div class="notice notice-error"><p>';
                echo sprintf(
                    __('MonCash OAuth2 credentials are required. Please enter your Client ID and Client Secret in the <a href="%s">payment gateway settings</a>.', 'moncash-woocommerce'),
                    admin_url('admin.php?page=wc-settings&tab=checkout&section=moncash')
                );
                echo '</p></div>';
            }
        }
    }

    /**
     * Validate admin options
     */
    public function validate_client_id_field($key, $value)
    {
        if (empty($value)) {
            WC_Admin_Settings::add_error(__('Client ID is required for MonCash OAuth2.', 'moncash-woocommerce'));
        }
        return $value;
    }

    public function validate_client_secret_field($key, $value)
    {
        if (empty($value)) {
            WC_Admin_Settings::add_error(__('Client Secret is required for MonCash OAuth2.', 'moncash-woocommerce'));
        }
        return $value;
    }

    // ===== OAUTH2 METHODS =====

    /**
     * Get OAuth2 Access Token
     */
    private function get_access_token()
    {
        if ($this->access_token_cache) {
            return $this->access_token_cache;
        }

        error_log('MonCash OAuth2: Getting access token');
        
        $oauth_url = $this->api_base_url . '/oauth/token';
        
        // Build authenticated URL as per official SDK
        $auth_url = str_replace('://', '://' . urlencode($this->client_id) . ':' . urlencode($this->client_secret) . '@', $oauth_url);
        
        $response = wp_remote_post($auth_url, array(
            'body' => array(
                'scope' => 'read,write',
                'grant_type' => 'client_credentials'
            ),
            'headers' => array(
                'Accept' => 'application/json'
            ),
            'timeout' => 30,
            'sslverify' => true,
        ));

        if (is_wp_error($response)) {
            error_log('MonCash OAuth2 ERROR: OAuth request failed: ' . $response->get_error_message());
            return false;
        }

        $response_code = wp_remote_retrieve_response_code($response);
        $body = wp_remote_retrieve_body($response);
        
        error_log('MonCash OAuth2 DEBUG: OAuth response code: ' . $response_code);

        if ($response_code === 200) {
            $token_data = json_decode($body, true);
            if (isset($token_data['access_token'])) {
                $this->access_token_cache = $token_data['access_token'];
                error_log('MonCash OAuth2 SUCCESS: Access token obtained');
                return $this->access_token_cache;
            }
        }

        error_log('MonCash OAuth2 ERROR: Failed to get access token. Response: ' . $body);
        return false;
    }

    /**
     * Make API call to MonCash REST endpoints
     */
    private function make_api_call($endpoint, $payload)
    {
        $access_token = $this->get_access_token();
        if (!$access_token) {
            error_log('MonCash OAuth2 ERROR: Cannot make API call without access token');
            return false;
        }

        $url = $this->api_base_url . $endpoint;
        
        error_log('MonCash OAuth2 DEBUG: API call to: ' . $url);
        error_log('MonCash OAuth2 DEBUG: Payload: ' . json_encode($payload));

        $response = wp_remote_post($url, array(
            'body' => json_encode($payload),
            'headers' => array(
                'Accept' => 'application/json',
                'Authorization' => 'Bearer ' . $access_token,
                'Content-Type' => 'application/json'
            ),
            'timeout' => 30,
            'sslverify' => true,
        ));

        if (is_wp_error($response)) {
            error_log('MonCash OAuth2 ERROR: API call failed: ' . $response->get_error_message());
            return false;
        }

        $response_code = wp_remote_retrieve_response_code($response);
        $body = wp_remote_retrieve_body($response);
        
        error_log('MonCash OAuth2 DEBUG: API response code: ' . $response_code);
        error_log('MonCash OAuth2 DEBUG: API response body: ' . substr($body, 0, 500) . '...');

        if ($response_code === 200 || $response_code === 202) {
            return json_decode($body, true);
        }

        error_log('MonCash OAuth2 ERROR: API call failed with code ' . $response_code);
        return false;
    }

    /**
     * Verify transaction using OAuth2 API
     */
    private function verify_transaction($transaction_id)
    {
        error_log('MonCash OAuth2: Verifying transaction: ' . $transaction_id);

        // Try transaction endpoint first
        $result = $this->make_api_call('/v1/RetrieveTransactionPayment', array(
            'transactionId' => $transaction_id
        ));

        if ($result && isset($result['status']) && $result['status'] === 200) {
            error_log('MonCash OAuth2 SUCCESS: Transaction verified via transaction endpoint');
            return $result;
        }

        // Try order endpoint as fallback
        $result = $this->make_api_call('/v1/RetrieveOrderPayment', array(
            'orderId' => $transaction_id
        ));

        if ($result && isset($result['status']) && $result['status'] === 200) {
            error_log('MonCash OAuth2 SUCCESS: Transaction verified via order endpoint');
            return $result;
        }

        error_log('MonCash OAuth2 ERROR: Transaction verification failed on both endpoints');
        return false;
    }

    /**
     * Process the payment using OAuth2 CreatePayment endpoint
     */
    public function process_payment($order_id)
    {
        $order = wc_get_order($order_id);
        
        error_log('MonCash OAuth2: Processing payment for order: ' . $order_id);

        // Validate credentials
        if (empty($this->client_id) || empty($this->client_secret)) {
            wc_add_notice(__('MonCash payment method is not configured properly. Please contact support.', 'moncash-woocommerce'), 'error');
            return array(
                'result' => 'fail',
                'messages' => 'Payment configuration error'
            );
        }

        // Create payment via MonCash API
        $payment_data = $this->create_payment($order);
        
        if (!$payment_data) {
            wc_add_notice(__('Unable to process payment with MonCash. Please try again or contact support.', 'moncash-woocommerce'), 'error');
            return array(
                'result' => 'fail',
                'messages' => 'Payment creation failed'
            );
        }

        // Get payment token and construct redirect URL
        $payment_token = null;
        if (isset($payment_data['payment_token'])) {
            if (is_array($payment_data['payment_token']) && isset($payment_data['payment_token']['token'])) {
                $payment_token = $payment_data['payment_token']['token'];
            } else if (is_string($payment_data['payment_token'])) {
                $payment_token = $payment_data['payment_token'];
            }
        }
        
        if (!$payment_token) {
            error_log('MonCash OAuth2 ERROR: No payment token received');
            wc_add_notice(__('Payment token not received. Please try again.', 'moncash-woocommerce'), 'error');
            return array(
                'result' => 'fail',
                'messages' => 'No payment token'
            );
        }

        // Construct redirect URL with token
        $redirect_base = ($this->environment === 'sandbox') 
            ? 'https://sandbox.moncashbutton.digicelgroup.com/Moncash-middleware' 
            : 'https://moncashbutton.digicelgroup.com/Moncash-middleware';
            
        $redirect_url = $redirect_base . '/Payment/Redirect?token=' . urlencode($payment_token);
        
        error_log('MonCash OAuth2 SUCCESS: Redirecting to: ' . $redirect_url);
        
        return array(
            'result' => 'success',
            'redirect' => $redirect_url
        );
    }

    /**
     * Create payment using MonCash CreatePayment API
     */
    private function create_payment($order)
    {
        error_log('MonCash OAuth2: Creating payment for order: ' . $order->get_id());
        
        $order_id = $this->invoice_prefix . $order->get_id();
        $amount = floatval($order->get_total());
        
        // Validate amount
        if ($amount <= 0) {
            error_log('MonCash OAuth2 ERROR: Invalid amount: ' . $amount);
            return false;
        }
        
        $payload = array(
            'orderId' => $order_id,
            'amount' => $amount
        );
        
        error_log('MonCash OAuth2 DEBUG: CreatePayment payload: ' . json_encode($payload));
        
        $result = $this->make_api_call('/v1/CreatePayment', $payload);
        
        if ($result && isset($result['payment_token'])) {
            error_log('MonCash OAuth2 SUCCESS: Payment created successfully');
            return $result;
        }
        
        return false;
    }

    /**
     * Handle return from MonCash
     */
    public function handle_return()
    {
        if (isset($_GET['transactionId']) && !empty($_GET['transactionId'])) {
            $transaction_id = sanitize_text_field($_GET['transactionId']);
            
            error_log('MonCash OAuth2: Handling return with transaction ID: ' . $transaction_id);

            // Verify the transaction
            $transaction_data = $this->verify_transaction($transaction_id);
            
            if ($transaction_data && isset($transaction_data['status']) && $transaction_data['status'] === 200) {
                $payment_data = $transaction_data['payment'] ?? array();
                $order_reference = $payment_data['reference'] ?? null;
                
                error_log('MonCash OAuth2 DEBUG: Payment data: ' . json_encode($payment_data));
                error_log('MonCash OAuth2 DEBUG: Order reference: ' . $order_reference);
                
                if ($order_reference) {
                    // Extract order ID from reference (remove prefix)
                    $order_id = str_replace($this->invoice_prefix, '', $order_reference);
                    error_log('MonCash OAuth2 DEBUG: Extracted order ID: ' . $order_id);
                    
                    $order = wc_get_order($order_id);
                    if ($order) {
                        error_log('MonCash OAuth2 DEBUG: Order found, current status: ' . $order->get_status());
                        
                        if (!in_array($order->get_status(), array('completed', 'processing'))) {
                            $order->payment_complete($transaction_id);
                            $order->add_order_note('Payment completed via MonCash OAuth2. Transaction ID: ' . $transaction_id);
                            
                            error_log('MonCash OAuth2 SUCCESS: Order ' . $order_id . ' completed');
                            wp_redirect($order->get_checkout_order_received_url());
                            exit;
                        } else {
                            error_log('MonCash OAuth2 INFO: Order ' . $order_id . ' already processed');
                            wp_redirect($order->get_checkout_order_received_url());
                            exit;
                        }
                    } else {
                        error_log('MonCash OAuth2 ERROR: Order not found for ID: ' . $order_id);
                    }
                } else {
                    error_log('MonCash OAuth2 ERROR: No order reference in payment data');
                }
            } else {
                error_log('MonCash OAuth2 ERROR: Invalid transaction data structure');
                if ($transaction_data) {
                    error_log('MonCash OAuth2 DEBUG: Transaction data: ' . json_encode($transaction_data));
                }
            }
            
            error_log('MonCash OAuth2 ERROR: Transaction verification failed');
            wc_add_notice(__('Payment verification failed. Please contact support.', 'moncash-woocommerce'), 'error');
            wp_redirect(wc_get_checkout_url());
            exit;
        }
    }

    /**
     * Handle webhook (if needed for future implementations)
     */
    public function webhook_handler()
    {
        error_log('MonCash OAuth2: Webhook received');
        
        $body = file_get_contents('php://input');
        error_log('MonCash OAuth2 DEBUG: Webhook body: ' . $body);
        
        // Process webhook data here if MonCash sends webhooks
        
        http_response_code(200);
        echo 'OK';
        exit;
    }
}