<?php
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

namespace Milople\ProductTabs\Api\Data;

interface TabInterface
{
    const TAB_ID = 'tab_id';
    const TITLE = 'title';
    const CONTENT = 'content';
    const STATUS = 'status';
    const SORT_ORDER = 'sort_order';
    const LAYOUT_TYPE = 'layout_type';
    const TAB_TYPE = 'tab_type';
    const STORE_IDS = 'store_ids';
    const CUSTOMER_GROUP_IDS = 'customer_group_ids';
    const PRODUCT_IDS = 'product_ids';
    const CATEGORY_IDS = 'category_ids';
    const ALIAS = 'alias';
    const SELECT_TEMPLATE = 'select_template';

    public function milople_getTabId();
    public function milople_setTabId($milople_tabId);
    public function milople_getTitle();
    public function milople_setTitle($milople_title);
    public function milople_getContent();
    public function milople_setContent($milople_content);
    public function milople_getStatus();
    public function milople_setStatus($milople_status);
    public function milople_getSortOrder();
    public function milople_setSortOrder($milople_sortOrder);
    public function milople_getLayoutType();
    public function milople_setLayoutType($milople_layoutType);
    public function milople_getTabType();
    public function milople_setTabType($milople_tabType);
    public function milople_getStoreIds();
    public function milople_setStoreIds($milople_storeIds);
    public function milople_getCustomerGroupIds();
    public function milople_setCustomerGroupIds($milople_customerGroupIds);
    public function milople_getProductIds();
    public function milople_setProductIds($milople_productIds);
    public function milople_getCategoryIds();
    public function milople_setCategoryIds($milople_categoryIds);
    public function milople_getAlias();
    public function milople_setAlias($milople_alias);
    public function milople_getSelectTemplate();
    public function milople_setSelectTemplate($milople_selectTemplate);
}
