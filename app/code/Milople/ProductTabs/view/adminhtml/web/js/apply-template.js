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
    'uiRegistry',
    'Magento_Ui/js/form/element/select',
    'jquery',
    'Magento_Ui/js/modal/confirm',
    'Magento_Ui/js/modal/alert',
    'mage/translate'
], function (uiRegistry, Select, $, confirm, uiAlert, $t) {
    'use strict';

    return Select.extend({
        defaults: {
            templateContentUrl: '',
            applyTemplateUrl: '',
            targetField: 'content',
            isInitialized: false,
            lastAppliedValue: '',
            isResetting: false
        },

        initialize: function () {
            this._super();
            this.isInitialized = false;
            var self = this;

            this.lastAppliedValue = this.value();

            setTimeout(function () {
                self.isInitialized = true;
                if (!self.lastAppliedValue && self.value()) {
                    self.lastAppliedValue = self.value();
                }
            }, 500);
            return this;
        },

        onUpdate: function (value) {
            this._super();
            if (!this.isInitialized || this.isResetting) {
                return;
            }
            if (value) {
                this._milople_confirmAndApply(value);
            }
        },

        _milople_confirmAndApply: function (templateId) {
            this._milople_applyContent(templateId);
        },

        _milople_applyContent: function (templateId) {
            var self = this;
            $('body').trigger('processStart');
            $.ajax({
                url: self.templateContentUrl,
                type: 'GET',
                dataType: 'json',
                data: {
                    template_id: templateId
                },
                success: function (response) {
                    if (!response || !response.success || !response.content) {
                        $('body').trigger('processStop');
                        self._milople_restorePrevious();
                        uiAlert({
                            title: $t('Error'),
                            content: $t('Template content could not be loaded.'),
                            actions: { always: function () { } }
                        });
                        return;
                    }
                    self.lastAppliedValue = templateId;
                    self._milople_setFormContent(response.content);
                    $('body').trigger('processStop');
                },
                error: function () {
                    $('body').trigger('processStop');
                    self._milople_restorePrevious();
                    uiAlert({
                        title: $t('Error'),
                        content: $t('Could not load template. Please try again.'),
                        actions: { always: function () { } }
                    });
                }
            });
        },

        _milople_setFormContent: function (content) {
            var componentName = 'producttabs_tab_form.producttabs_tab_form.content_fieldset.content';
            var component = uiRegistry.get(componentName);
            if (component && typeof component.value === 'function') {
                component.value(content);
            }
            var editorId = 'producttabs_tab_form_content';
            if (window.tinyMCE && window.tinyMCE.get(editorId)) {
                window.tinyMCE.get(editorId).setContent(content);
            } else if (window.tinyMCE && window.tinyMCE.activeEditor) {
                window.tinyMCE.activeEditor.setContent(content);
            }

            var $textarea = $('#producttabs_tab_form_content');
            if ($textarea.length) {
                $textarea.val(content);
            }
        },

        _milople_restorePrevious: function () {
            var self = this;
            this.isResetting = true;
            this.value(this.lastAppliedValue || '');
            setTimeout(function () {
                self.isResetting = false;
            }, 200);
        }
    });
});