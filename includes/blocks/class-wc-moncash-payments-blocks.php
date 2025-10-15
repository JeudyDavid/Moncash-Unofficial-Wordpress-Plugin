<?php

use Automattic\WooCommerce\Blocks\Payments\Integrations\AbstractPaymentMethodType;

/**
 * MonCash Payments Blocks integration
 *
 * @since 2.0.0
 */
final class MonCash_Blocks_Support extends AbstractPaymentMethodType
{
    /**
     * The gateway instance.
     *
     * @var MonCash_WC_Gateway
     */
    private $gateway;

    /**
     * Payment method name/id/slug.
     *
     * @var string
     */
    protected $name = 'moncash';

    /**
     * Initializes the payment method type.
     */
    public function initialize()
    {
        $this->settings = get_option('woocommerce_moncash_settings', []);
        $gateways       = WC()->payment_gateways->payment_gateways();
        $this->gateway  = isset($gateways[$this->name]) ? $gateways[$this->name] : null;
    }

    /**
     * Returns if this payment method should be active. If false, the scripts will not be enqueued.
     *
     * @return boolean
     */
    public function is_active()
    {
        return $this->gateway && $this->gateway->is_available();
    }

    /**
     * Returns an array of scripts/handles to be registered for this payment method.
     *
     * @return array
     */
    public function get_payment_method_script_handles()
    {
        $script_path       = '/assets/js/blocks.js';
        $script_asset_path = WC_MonCash_Payments::plugin_abspath() . 'assets/js/blocks.asset.php';
        $script_asset      = file_exists($script_asset_path)
            ? require($script_asset_path)
            : [
                'dependencies' => [],
                'version'      => '2.0.0'
            ];
        $script_url        = WC_MonCash_Payments::plugin_url() . $script_path;

        wp_enqueue_script(
            'moncash-payments-blocks',
            $script_url,
            $script_asset['dependencies'],
            $script_asset['version'],
            true
        );

        wp_localize_script(
            'moncash-payments-blocks',
            'moncash_data',
            $this->get_payment_method_data()
        );

        return ['moncash-payments-blocks'];
    }

    /**
     * Returns an array of key=>value pairs of data made available to the payment methods script.
     *
     * @return array
     */
    public function get_payment_method_data()
    {
        return [
            'title'       => $this->get_setting('title') ?: __('MonCash', 'moncash-woocommerce'),
            'description' => $this->get_setting('description') ?: __('Pay securely with your MonCash account', 'moncash-woocommerce'),
            'order_button_text' => __('Proceed to MonCash', 'moncash-woocommerce'),
            'supports'    => ['products'],
        ];
    }
}