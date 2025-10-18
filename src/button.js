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

        // Initial check on page load
        var selectedMethod = $('input[name="payment_method"]:checked').val();
        if (selectedMethod === 'moncash') {
            showMonCashInfo();
        }
    }

    function showMonCashInfo() {
        // Add any MonCash-specific UI elements or information
        console.log('MonCash payment method selected');
        
        // You can add specific validations or UI changes here
        // For example, show currency notice if not HTG
        if (typeof woocommerce_params !== 'undefined' && woocommerce_params.currency !== 'HTG') {
            showCurrencyNotice();
        }
    }

    function hideMonCashInfo() {
        // Hide MonCash-specific UI elements
        console.log('MonCash payment method deselected');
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