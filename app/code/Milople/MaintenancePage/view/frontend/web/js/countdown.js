/**
 * 
 * Milople Technologies Pvt. Ltd.
 *
 * Do not edit or add to this file if you wish to upgrade the module to newer 
 * versions in the future. If you wish to customize the module for your 
 * needs please contact us to https://www.milople.com/contact-us.html.
 *
 * @category    Ecommerce
 * @package     Milople_MaintenancePage
 * @author      Milople Technologies
 * @link        https://www.milople.com/magento-2-maintenance-page.html
 * @copyright   Copyright (c) Milople Technologies Pvt. Ltd.
 * 
 */ 

define(['jquery'], function ($) {
    'use strict';
    return function (config, element) {
        var milople_remaining = parseInt(config.remaining);
        var milople_endTime = new Date().getTime() + (milople_remaining * 1000);
        if (isNaN(milople_remaining)) {
            // Fallback for older config or string usage
            var milople_endDateString = config.endDate || $(element).data('enddate');
            milople_endTime = new Date(milople_endDateString).getTime();
        }

        function milople_pad(milople_n) {
            return (milople_n < 10 ? '0' : '') + milople_n;
        }

        var milople_timer = setInterval(function () {
            var milople_now = new Date().getTime();
            var milople_distance = milople_endTime - milople_now;

            if (milople_distance < 0) {
                clearInterval(milople_timer);
                $(element).html("<div class='we-are-live'>We are going live! Redirecting...</div>");
                setTimeout(function () {
                    window.location.href = config.baseUrl || '/';
                }, 1500);
                return;
            }

            var milople_d = Math.floor(milople_distance / (1000 * 60 * 60 * 24));
            var milople_h = Math.floor((milople_distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            var milople_m = Math.floor((milople_distance % (1000 * 60 * 60)) / (1000 * 60));
            var milople_s = Math.floor((milople_distance % (1000 * 60)) / 1000);

            $("#milople_days").text(milople_pad(milople_d));
            $("#milople_hours").text(milople_pad(milople_h));
            $("#milople_minutes").text(milople_pad(milople_m));
            $("#milople_seconds").text(milople_pad(milople_s));
        }, 1000);
    };
});




