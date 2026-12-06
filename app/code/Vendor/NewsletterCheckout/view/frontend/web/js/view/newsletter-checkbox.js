define([
    'uiComponent',
    'ko',
    'Magento_Customer/js/model/customer'
], function (Component, ko, customer) {
    'use strict';

    return Component.extend({
        defaults: {
            template: 'Vendor_NewsletterCheckout/newsletter-checkbox'
        },

        isSubscribed: ko.observable(true),

        isVisible: function () {
            // Show only if enabled in config AND customer is NOT logged in (Guest)
            return this.isEnabled() && !customer.isLoggedIn();
        },

        isEnabled: function () {
            return window.checkoutConfig && 
                   window.checkoutConfig.newsletterCheckout && 
                   window.checkoutConfig.newsletterCheckout.enabled;
        },

        getLabel: function () {
            return (window.checkoutConfig && 
                   window.checkoutConfig.newsletterCheckout && 
                   window.checkoutConfig.newsletterCheckout.label) || 'Subscribe to our newsletter';
        }
    });
});