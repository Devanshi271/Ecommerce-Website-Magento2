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

namespace Milople\ProductTabs\Block\Product\View;

use Magento\Framework\View\Element\Template;
use Milople\ProductTabs\Model\ResourceModel\Tab\CollectionFactory;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Framework\Registry;

class Tabs extends Template
{
    protected $milople_collectionFactory;
    protected $milople_productRepository;
    protected $milople_registry;
    protected $milople_storeManager;
    protected $milople_customerSession;
    protected $milople_filterProvider;

    protected $milople_product;

    /**
     * @param Template\Context $milople_context
     * @param \Milople\ProductTabs\Model\ResourceModel\Tab\CollectionFactory $milople_collectionFactory
     * @param ProductRepositoryInterface $milople_productRepository
     * @param Registry $milople_registry
     * @param \Magento\Customer\Model\Session $milople_customerSession
     * @param \Magento\Cms\Model\Template\FilterProvider $milople_filterProvider
     * @param array $milople_data
     */
    public function __construct(
        Template\Context $milople_context,
        \Milople\ProductTabs\Model\ResourceModel\Tab\CollectionFactory $milople_collectionFactory,
        ProductRepositoryInterface $milople_productRepository,
        Registry $milople_registry,
        \Magento\Customer\Model\Session $milople_customerSession,
        \Magento\Cms\Model\Template\FilterProvider $milople_filterProvider,
        array $milople_data = []
    ) {
        $this->milople_collectionFactory = $milople_collectionFactory;
        $this->milople_productRepository = $milople_productRepository;
        $this->milople_registry = $milople_registry;
        $this->milople_storeManager = $milople_context->getStoreManager();
        $this->milople_customerSession = $milople_customerSession;
        $this->milople_filterProvider = $milople_filterProvider;
        parent::__construct($milople_context, $milople_data);
    }

    /**
     * Filter the content to process directives (widgets, etc.)
     *
     * @param string $milople_content
     * @return string
     */
    public function milople_filterContent($milople_content)
    {
        return $this->milople_filterProvider->getPageFilter()->filter($milople_content);
    }

    public function milople_setProduct($milople_product)
    {
        $this->milople_product = $milople_product;
        return $this;
    }

    public function milople_getProduct()
    {
        if ($this->milople_product === null) {
            $this->milople_product = $this->milople_registry->registry('current_product');
        }
        return $this->milople_product;
    }

    public function milople_getTabs()
    {
        $milople_product = $this->milople_getProduct();
        if (!$milople_product || !$milople_product->getId())
            return [];

        $milople_collection = $this->milople_collectionFactory->create();
        $milople_collection->addFieldToFilter('status', 1);
        $milople_collection->setOrder('tab_id', 'ASC');

        $milople_activeTabs = [];
        $milople_currentStoreId = (int) $this->milople_storeManager->getStore()->getId();
        $milople_currentGroupId = (int) $this->milople_customerSession->getCustomerGroupId();

        $milople_tabsByAlias = [];

        foreach ($milople_collection as $milople_tab) {
            $milople_storeIdsStr = $milople_tab->getStoreIds();
            if ($milople_storeIdsStr !== null && $milople_storeIdsStr !== '') {
                $milople_storeIds = explode(',', $milople_storeIdsStr);
                if (!in_array(0, $milople_storeIds) && !in_array($milople_currentStoreId, $milople_storeIds)) {
                    continue;
                }
            }

            $milople_groupIdsStr = $milople_tab->getCustomerGroupIds();
            if ($milople_groupIdsStr !== null && $milople_groupIdsStr !== '') {
                $milople_groupIds = explode(',', $milople_groupIdsStr);
                if (!in_array($milople_currentGroupId, $milople_groupIds)) {
                    continue;
                }
            }

            $milople_productIdsStr = $milople_tab->getProductIds();
            if ($milople_productIdsStr !== null && $milople_productIdsStr !== '') {
                $milople_productIds = explode(',', $milople_productIdsStr);
                if (!in_array($milople_product->getId(), $milople_productIds)) {
                    continue;
                }
            }

            $milople_categoryIdsStr = $milople_tab->getCategoryIds();
            if ($milople_categoryIdsStr !== null && $milople_categoryIdsStr !== '') {
                $milople_categoryIds = explode(',', $milople_categoryIdsStr);
                $milople_productCategoryIds = (array) $milople_product->getCategoryIds();
                $milople_intersect = array_intersect($milople_productCategoryIds, $milople_categoryIds);
                if (empty($milople_intersect)) {
                    continue;
                }
            }

            if ($milople_tab instanceof \Milople\ProductTabs\Model\Tab && !$milople_tab->validate($milople_product)) {
                continue;
            }

            $milople_slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', (string)$milople_tab->getTitle()), '-'));
            if ($milople_tab->getTabType() != 'default' || !$milople_tab->getAlias()) {
                $milople_alias = $milople_tab->getAlias() ?: ($milople_slug ?: 'milople_tab_' . $milople_tab->getId());
            } else {
                $milople_alias = $milople_tab->getAlias();
            }

            $milople_tabsByAlias[$milople_alias] = [
                'id' => $milople_tab->getId(),
                'alias' => $milople_tab->getAlias(),
                'title' => $milople_tab->getTitle(),
                'content' => $milople_tab->getContent(),
                'layout' => $milople_tab->getLayoutType(),
                'type' => $milople_tab->getTabType(),
                'sort_order' => (int) $milople_tab->getSortOrder(),
                'status' => (int) $milople_tab->getStatus()
            ];
        }

        $milople_activeTabs = array_values($milople_tabsByAlias);

        usort($milople_activeTabs, function ($milople_a, $milople_b) {
            return $milople_a['sort_order'] <=> $milople_b['sort_order'];
        });

        return $milople_activeTabs;
    }

}
