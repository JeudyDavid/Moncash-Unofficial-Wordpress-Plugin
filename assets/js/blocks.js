(()=>{"use strict";
    const { registerPaymentMethod } = window.wc.wcBlocksRegistry;
    const { decodeEntities } = window.wp.htmlEntities;
    const { getSetting } = window.wc.wcSettings;

    const settings = getSetting('moncash_data', {});
    const wcSettings = getSetting('wcSettings', {});

    const defaultLabel = 'MonCash';
    const label = decodeEntities(settings.title) || defaultLabel;

    // Content component
    const Content = () => {
        return decodeEntities(settings.description || '');
    };

    // Label component
    const Label = (props) => {
        const { PaymentMethodLabel } = props.components;
        return window.React.createElement(PaymentMethodLabel, { text: label });
    };

    // MonCash payment method config
    const MonCashPaymentMethod = {
        name: 'moncash',
        label: window.React.createElement(Label, {}),
        content: window.React.createElement(Content, {}),
        edit: window.React.createElement(Content, {}),
        canMakePayment: () => true,
        ariaLabel: label,
        supports: {
            features: settings.supports || ['products'],
            showSavedCards: false,
            showSaveOption: false,
        },
        paymentMethodId: 'moncash',
        placeOrderButtonLabel: 'Proceed to MonCash',
    };

    registerPaymentMethod(MonCashPaymentMethod);
})();