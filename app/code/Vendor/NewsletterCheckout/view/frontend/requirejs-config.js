var config = {
    config: {
        mixins: {
            'Magento_Checkout/js/action/place-order': {
                'Vendor_NewsletterCheckout/js/mixin/place-order-mixin': true
            },
            'Magento_Checkout/js/action/set-payment-information': {
                'Vendor_NewsletterCheckout/js/mixin/place-order-mixin': true
            }
        }
    }
};
