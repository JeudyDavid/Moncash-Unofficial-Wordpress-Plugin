import { registerPaymentMethod } from '@woocommerce/blocks-registry';
import { decodeEntities } from '@wordpress/html-entities';
import { getSetting } from '@woocommerce/settings';

const settings = getSetting('moncash_data', {});
const wcSettings = getSetting('wcSettings', {});

const defaultLabel = 'MonCash OAuth2';

const label = decodeEntities(settings.title) || defaultLabel;

/**
 * Content component
 */
const Content = () => {
    return decodeEntities(settings.description || '');
};

/**
 * Label component
 *
 * @param {*} props Props from payment API.
 */
const Label = (props) => {
    const { PaymentMethodLabel } = props.components;
    return <PaymentMethodLabel text={label} />;
};

/**
 * MonCash payment method config object.
 */
const MonCashPaymentMethod = {
    name: 'moncash',
    label: <Label />,
    content: <Content />,
    edit: <Content />,
    canMakePayment: () => true,
    ariaLabel: label,
    supports: {
        features: settings.supports || ['products'],
        showSavedCards: false,
        showSaveOption: false,
    },
    paymentMethodId: 'moncash',
    // Ensure proper nonce handling
    placeOrderButtonLabel: 'Proceed to MonCash',
};

registerPaymentMethod(MonCashPaymentMethod);