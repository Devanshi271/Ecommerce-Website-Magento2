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

define([
    'jquery',
    'mage/cookies'
], function ($) {
    'use strict';

    return function (config) {
        if ($.mage.cookies.get('milople_whitelisted_ip')) {
            $.mage.cookies.clear('milople_whitelisted_ip');
        }
    };
});
