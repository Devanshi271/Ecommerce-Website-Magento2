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

namespace Milople\ProductTabs\Model;

use Magento\Rule\Model\AbstractModel;
use Milople\ProductTabs\Api\Data\TabInterface;
use Magento\Framework\Model\Context;
use Magento\Framework\Registry;
use Magento\Framework\Data\FormFactory;
use Magento\Framework\Stdlib\DateTime\TimezoneInterface;
use Magento\Rule\Model\Condition\CombineFactory;
use Magento\CatalogRule\Model\Rule\Condition\CombineFactory as CatalogCombineFactory;
use Magento\Framework\Model\ResourceModel\AbstractResource;
use Magento\Framework\Data\Collection\AbstractDb;

class Tab extends AbstractModel implements TabInterface
{
    protected $_idFieldName = 'tab_id';
    protected $_milople_condCombineFactory;
    protected $_milople_condProdCombineF;

    /**
     * @param Context $milople_context
     * @param Registry $milople_registry
     * @param FormFactory $milople_formFactory
     * @param TimezoneInterface $milople_localeDate
     * @param \Magento\Rule\Model\Condition\CombineFactory $milople_condCombineFactory
     * @param \Magento\CatalogRule\Model\Rule\Condition\CombineFactory $milople_condProdCombineF
     * @param AbstractResource|null $milople_resource
     * @param AbstractDb|null $milople_resourceCollection
     * @param array $milople_data
     */
    public function __construct(
        Context $milople_context,
        Registry $milople_registry,
        FormFactory $milople_formFactory,
        TimezoneInterface $milople_localeDate,
        \Magento\Rule\Model\Condition\CombineFactory $milople_condCombineFactory,
        \Magento\CatalogRule\Model\Rule\Condition\CombineFactory $milople_condProdCombineF,
        AbstractResource $milople_resource = null,
        AbstractDb $milople_resourceCollection = null,
        array $milople_data = []
    ) {
        $this->_milople_condCombineFactory = $milople_condCombineFactory;
        $this->_milople_condProdCombineF = $milople_condProdCombineF;
        parent::__construct($milople_context, $milople_registry, $milople_formFactory, $milople_localeDate, $milople_resource, $milople_resourceCollection, $milople_data);
    }

    protected function _construct()
    {
        $this->_init(\Milople\ProductTabs\Model\ResourceModel\Tab::class);
    }

    public function getConditionsInstance()
    {
        return $this->_milople_condProdCombineF->create();
    }

    public function getActionsInstance()
    {
        return $this->_milople_condCombineFactory->create();
    }

    public function beforeSave()
    {
        parent::beforeSave();

        $milople_customerGroupIds = $this->getData(self::CUSTOMER_GROUP_IDS);
        if (is_array($milople_customerGroupIds)) {
            $this->setData(self::CUSTOMER_GROUP_IDS, implode(',', $milople_customerGroupIds));
        }

        $milople_storeIds = $this->getData(self::STORE_IDS);
        if (is_array($milople_storeIds)) {
            $this->setData(self::STORE_IDS, implode(',', $milople_storeIds));
        }

        $milople_content = $this->getData(self::CONTENT);
        if (is_array($milople_content)) {
            $this->setData(self::CONTENT, implode('', $milople_content));
        }

        return $this;
    }

    public function milople_getTabId()
    {
        return $this->getData(self::TAB_ID);
    }

    public function milople_setTabId($milople_tabId)
    {
        return $this->setData(self::TAB_ID, $milople_tabId);
    }

    public function milople_getTitle()
    {
        return $this->getData(self::TITLE);
    }

    public function milople_setTitle($milople_title)
    {
        return $this->setData(self::TITLE, $milople_title);
    }

    public function milople_getContent()
    {
        return $this->getData(self::CONTENT);
    }

    public function milople_setContent($milople_content)
    {
        return $this->setData(self::CONTENT, $milople_content);
    }

    public function milople_getStatus()
    {
        return $this->getData(self::STATUS);
    }

    public function milople_setStatus($milople_status)
    {
        return $this->setData(self::STATUS, $milople_status);
    }

    public function milople_getSortOrder()
    {
        return $this->getData(self::SORT_ORDER);
    }

    public function milople_setSortOrder($milople_sortOrder)
    {
        return $this->setData(self::SORT_ORDER, $milople_sortOrder);
    }

    public function milople_getLayoutType()
    {
        return $this->getData(self::LAYOUT_TYPE);
    }

    public function milople_setLayoutType($milople_layoutType)
    {
        return $this->setData(self::LAYOUT_TYPE, $milople_layoutType);
    }

    public function milople_getTabType()
    {
        return $this->getData(self::TAB_TYPE);
    }

    public function milople_setTabType($milople_tabType)
    {
        return $this->setData(self::TAB_TYPE, $milople_tabType);
    }

    public function milople_getStoreIds()
    {
        return $this->getData(self::STORE_IDS);
    }

    public function milople_setStoreIds($milople_storeIds)
    {
        return $this->setData(self::STORE_IDS, $milople_storeIds);
    }

    public function milople_getCustomerGroupIds()
    {
        return $this->getData(self::CUSTOMER_GROUP_IDS);
    }

    public function milople_setCustomerGroupIds($milople_customerGroupIds)
    {
        return $this->setData(self::CUSTOMER_GROUP_IDS, $milople_customerGroupIds);
    }

    public function milople_getProductIds()
    {
        return $this->getData(self::PRODUCT_IDS);
    }

    public function milople_setProductIds($milople_productIds)
    {
        return $this->setData(self::PRODUCT_IDS, $milople_productIds);
    }

    public function milople_getCategoryIds()
    {
        return $this->getData(self::CATEGORY_IDS);
    }

    public function milople_setCategoryIds($milople_categoryIds)
    {
        return $this->setData(self::CATEGORY_IDS, $milople_categoryIds);
    }

    public function milople_getAlias()
    {
        return $this->getData(self::ALIAS);
    }

    public function milople_setAlias($milople_alias)
    {
        return $this->setData(self::ALIAS, $milople_alias);
    }

    public function milople_getSelectTemplate()
    {
        return $this->getData(self::SELECT_TEMPLATE);
    }

    public function milople_setSelectTemplate($milople_selectTemplate)
    {
        return $this->setData(self::SELECT_TEMPLATE, $milople_selectTemplate);
    }
}