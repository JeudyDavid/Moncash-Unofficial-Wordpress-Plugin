/**
 * MonCash OAuth2 Button Script for Checkout
 * Handles dynamic interactions on the checkout page
 */

(function($) {
    'use strict';

    $(document).ready(function() {
        // Initialize MonCash checkout functionality
        if (typeof wc_checkout_params !== 'undefined') {
            initMonCashCheckout();
        }
    });

    function initMonCashCheckout() {
        // Handle payment method selection
        $('body').on('change', 'input[name="payment_method"]', function() {
            var selectedMethod = $(this).val();
            
            if (selectedMethod === 'moncash') {
                // Show MonCash specific information
                showMonCashInfo();
            } else {
                // Hide MonCash specific information
                hideMonCashInfo();
            }
        });

        var selectedMethod = $('input[name="payment_method"]:checked').val();
        if (selectedMethod === 'moncash') {
            showMonCashInfo();
        }
    }

    function showMonCashInfo() {
        if (typeof woocommerce_params !== 'undefined' && woocommerce_params.currency !== 'HTG') {
            showCurrencyNotice();
        }
    }

    function hideMonCashInfo() {
        hideCurrencyNotice();
    }

    function showCurrencyNotice() {
        var notice = '<div id="moncash-currency-notice" class="woocommerce-info">' +
                    'Note: MonCash transactions will be processed in Haitian Gourde (HTG).' +
                    '</div>';
        
        if ($('#moncash-currency-notice').length === 0) {
            $('.woocommerce-checkout-payment').prepend(notice);
        }
    }

    function hideCurrencyNotice() {
        $('#moncash-currency-notice').remove();
    }

})(jQuery);