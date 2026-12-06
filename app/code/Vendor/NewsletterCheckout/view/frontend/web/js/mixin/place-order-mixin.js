define([
    'jquery',
    'mage/utils/wrapper'
], function ($, wrapper) {
    'use strict';

    return function (placeOrderAction) {
        return wrapper.wrap(placeOrderAction, function (originalAction, paymentData, messageContainer) {
            var isSubscribed = $('#newsletter-subscribe').is(':checked');
            
            if (paymentData.extension_attributes === undefined) {
                paymentData.extension_attributes = {};
            }
            
            paymentData.extension_attributes.is_subscribed = isSubscribed ? '1' : '0';
            
            return originalAction(paymentData, messageContainer);
        });
    };
});
