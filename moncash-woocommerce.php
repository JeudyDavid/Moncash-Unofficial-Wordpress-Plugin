<?php
/*
	Plugin Name:       Unoficial MonCash Payment Gateway Plugin for WooCommerce
	Plugin URI:        moncashbutton.digicelgroup.com
	Description:       Add MonCash payment gateway to your WooCommerce store and start accepting payments with Digicel MonCash.
	Version:           2.0.0
	Author:            David Jeudy
	Author URI:        https://DavidJeudy.me/
	License:           GPL-2.0+
	License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
	Text Domain:       moncash-woocommerce
	Domain Path:       /languages
	WC requires at least: 3.0.0
	WC tested up to:   6.7.1
*/

if (! defined('ABSPATH')) {
    exit;
}

define('MONCASH_WC_MAIN_FILE', __FILE__);
define('MONCASH_WC_URL', untrailingslashit(plugins_url('/', __FILE__)));
define('MONCASH_WC_VERSION', '2.0.0');

class WC_MonCash_Payments
{
    /**
     * @var WC_MonCash_Payments The single instance of the class
     */

    public function __construct()
    {
        add_action( 'before_woocommerce_init', [$this,'moncash_wc_before_init']);
        add_action('plugins_loaded', [$this, 'init'], 0);
        add_filter('woocommerce_payment_gateways', [$this, 'moncash_wc_add_gateway']);
        add_filter('plugin_action_links_' . plugin_basename(__FILE__), [$this, 'moncash_wc_plugin_action_links']);
        add_action('wp_enqueue_scripts', [$this, 'button_enqueue_scripts']);

        // Registers WooCommerce Blocks integration.
        add_action('woocommerce_blocks_loaded', array($this, 'woocommerce_gateway_moncash_woocommerce_block_support'));
    }

    public function button_enqueue_scripts()
    {
        if (is_checkout() || is_cart()) {
            wp_enqueue_script('moncash-button-checkout-script', plugin_dir_url(__FILE__) . 'assets/js/button.js', array('jquery'), '2.0.0', true);
        }
    }

    /**
     * Initialize the plugin
     */
    public function init()
    {
        // Check if WooCommerce is active
        if (!class_exists('WooCommerce')) {
            add_action('admin_notices', [$this, 'woocommerce_missing_notice']);
            return;
        }

        // Include the gateway class
        if (class_exists('WC_Payment_Gateway')) {
            require_once plugin_dir_path(__FILE__) . 'includes/class-moncash-wc-gateway.php';
        }
    }

    /**
     * WooCommerce missing notice
     */
    public function woocommerce_missing_notice()
    {
        echo '<div class="error"><p><strong>MonCash Payment Gateway</strong> requires WooCommerce to be installed and active.</p></div>';
    }

    /**
     * Plugin url.
     *
     * @return string
     */
    public static function plugin_url()
    {
        return untrailingslashit(plugins_url('/', __FILE__));
    }

    /**
     * Plugin url.
     *
     * @return string
     */
    public static function plugin_abspath()
    {
        return trailingslashit(plugin_dir_path(__FILE__));
    }

    /**
     * Add MonCash Gateway to WC
     **/
    public function moncash_wc_add_gateway($gateways)
    {
        if (class_exists('MonCash_WC_Gateway')) {
            $gateways[] = 'MonCash_WC_Gateway';
        }
        return $gateways;
    }

    /**
     * Add Settings link to the plugin entry in the plugins menu
     **/
    public static function moncash_wc_plugin_action_links($links)
    {
        $settings_link = array(
            'settings' => '<a href="' . admin_url('admin.php?page=wc-settings&tab=checkout&section=moncash') . '" title="View Settings">Settings</a>'
        );
        return array_merge($settings_link, $links);
    }

    /**
     * @param $available_gateways
     * @return mixed
     * Hide MonCash payment method if the currency is not HTG (Haitian Gourde)
     */
    public static function conditionally_hide_moncash_payment_gateways($available_gateways)
    {
        // Not in backend (admin)
        if (is_admin()) {
            return $available_gateways;
        }
        
        // TODO: Re-enable currency check later
        // $currency = get_woocommerce_currency();
        // if ($currency !== 'HTG') {
        //     unset($available_gateways['moncash']);
        // }
        
        return $available_gateways;
    }

    /**
     * before woocommerce init
     */
    function moncash_wc_before_init()
    {
        if (class_exists(\Automattic\WooCommerce\Utilities\FeaturesUtil::class)) {
            \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('custom_order_tables', __FILE__, true);
        }
    }

    /**
     * Registers WooCommerce Blocks integration.
     */
    public static function woocommerce_gateway_moncash_woocommerce_block_support()
    {
        if (class_exists('Automattic\WooCommerce\Blocks\Payments\Integrations\AbstractPaymentMethodType')) {
            require_once plugin_dir_path(__FILE__) . 'includes/blocks/class-wc-moncash-payments-blocks.php';
            
            if (class_exists('MonCash_Blocks_Support')) {
                add_action(
                    'woocommerce_blocks_payment_method_type_registration',
                    function (Automattic\WooCommerce\Blocks\Payments\PaymentMethodRegistry $payment_method_registry) {
                        $payment_method_registry->register(new MonCash_Blocks_Support());
                    },
                    20
                );
            }
        }
    }

}

new WC_MonCash_Payments();