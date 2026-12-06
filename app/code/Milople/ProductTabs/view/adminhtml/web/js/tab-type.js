/**
 *
 * Milople Technologies Pvt. Ltd.
 *
 * Do not edit or add to this file if you wish to upgrade the module to newer
 * versions in the future. If you wish to customize the module for your
 * needs please contact us to https://www.milople.com/contact-us.html.
 *
 * @category    Ecommerce
 * @package     Milople_ProductTabs
 * @author      Milople Technologies
 * @link        https://www.milople.com/magento-2-product-tabs.html
 * @copyright   Copyright (c) Milople Technologies Pvt. Ltd.
 *
 */

define([
    'Magento_Ui/js/form/element/select',
    'uiRegistry'
], function (Select, uiRegistry) {
    'use strict';

    return Select.extend({
        onUpdate: function (value) {
            this._super();
            this.updateContentValidation(value);
        },

        updateContentValidation: function (value) {
            var contentField = uiRegistry.get('producttabs_tab_form.producttabs_tab_form.content_fieldset.content');
            var contentFieldset = uiRegistry.get('producttabs_tab_form.producttabs_tab_form.content_fieldset');
            var selectTemplate = uiRegistry.get('producttabs_tab_form.producttabs_tab_form.general.select_template');
            var aliasField = uiRegistry.get('producttabs_tab_form.producttabs_tab_form.general.alias');

            if (contentFieldset) {
                contentFieldset.visible(value === 'html' || value === 'default');
            }
            if (selectTemplate) {
                selectTemplate.visible(value === 'html' || value === 'default');
            }
            if (aliasField) {
                aliasField.visible(value === 'default');
            }

            if (value === 'html' || value === 'default') {
                if (contentField) {
                    contentField.validation['required-entry'] = (value === 'html'); // Required for HTML, optional for Core Tabs
                    contentField.required(value === 'html');
                    if (typeof contentField.error === 'function') {
                        contentField.error(false);
                    }
                }
            } else {
                if (contentField) {
                    contentField.validation['required-entry'] = false;
                    contentField.required(false);
                    if (typeof contentField.error === 'function') {
                        contentField.error(false);
                    }
                }
                if (['related', 'upsell', 'crosssell'].indexOf(value) !== -1) {
                    if (contentField && typeof contentField.value === 'function') {
                        contentField.value('');
                        var editorId = 'producttabs_tab_form_content';
                        if (window.tinyMCE && window.tinyMCE.get(editorId)) {
                            window.tinyMCE.get(editorId).setContent('');
                        }
                    }
                    if (selectTemplate && typeof selectTemplate.value === 'function') {
                        selectTemplate.value('');
                    }
                }
            }
        },

        initialize: function () {
            this._super();
            var self = this;
            uiRegistry.get('producttabs_tab_form.producttabs_tab_form.content_fieldset.content', function (content) {
                self.updateContentValidation(self.value());
            });
            return this;
        }
    });
});
