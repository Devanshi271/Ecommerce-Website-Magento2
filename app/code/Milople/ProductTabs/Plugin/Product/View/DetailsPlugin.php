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

namespace Milople\ProductTabs\Plugin\Product\View;

use Magento\Catalog\Block\Product\View\Details;
use Milople\ProductTabs\Block\Product\View\TabsFactory;
use Milople\ProductTabs\Helper\Data as TabHelper;

class DetailsPlugin
{
    protected $milople_tabsFactory;
    protected $milople_helper;
    protected $milople_registry;
    protected $milople_preparePostData;

    /**
     * @param TabsFactory $milople_tabsFactory
     * @param TabHelper $milople_helper
     * @param \Magento\Framework\Registry $milople_registry
     * @param \Magento\Catalog\ViewModel\Product\Listing\PreparePostData $milople_preparePostData
     */
    public function __construct(
        TabsFactory $milople_tabsFactory,
        TabHelper $milople_helper,
        \Magento\Framework\Registry $milople_registry,
        \Magento\Catalog\ViewModel\Product\Listing\PreparePostData $milople_preparePostData
    ) {
        $this->milople_tabsFactory = $milople_tabsFactory;
        $this->milople_helper = $milople_helper;
        $this->milople_registry = $milople_registry;
        $this->milople_preparePostData = $milople_preparePostData;
    }

    public function afterGetGroupChildNames(Details $milople_subject, $milople_result, $milople_groupName)
    {
        if ($milople_groupName === 'detailed_info' && $this->milople_helper->milople_isEnabled()) {
            $milople_layout = $milople_subject->getLayout();
            if ($milople_layout) {
                $milople_layout->unsetElement('catalog.product.related');
                $milople_layout->unsetElement('product.info.upsell');
            }
        }

        if ($milople_groupName !== 'detailed_info' || !$this->milople_helper->milople_isEnabled()) {
            return $milople_result;
        }

        $milople_tabsBlock = $this->milople_tabsFactory->create();
        $milople_tabsBlock->milople_setProduct($milople_subject->getProduct());
        $milople_dbTabs = $milople_tabsBlock->milople_getTabs();

        $milople_dbTabsByAlias = [];
        foreach ($milople_dbTabs as $milople_tab) {
            $milople_slug = $this->milople_helper->milople_slugify($milople_tab['title'] ?? '');
            $milople_alias = $milople_tab['alias'] ?: ($milople_slug ?: 'milople_tab_' . $milople_tab['id']);
            $milople_dbTabsByAlias[$milople_alias] = $milople_tab;
        }

        $milople_mappings = [
            'product.info.description' => 'product.info.description',
            'product.attributes' => 'product.attributes',
            'reviews.tab' => 'reviews.tab'
        ];

        $milople_configMappings = [
            'product.info.description' => 'description',
            'product.attributes' => 'additional',
            'reviews.tab' => 'reviews'
        ];

        foreach (array_keys($milople_configMappings) as $milople_coreName) {
            if (!in_array($milople_coreName, $milople_result)) {
                if ($milople_subject->getLayout()->getBlock($milople_coreName)) {
                    $milople_result[] = $milople_coreName;
                }
            }
        }

        $milople_activeBlocks = [];

        foreach ($milople_result as $milople_name) {
            $milople_alias = $milople_mappings[$milople_name] ?? $milople_name;
            $milople_childBlock = $milople_subject->getLayout()->getBlock($milople_name);

            if (!$milople_childBlock)
                continue;

            $milople_isDefaultEnabled = (bool) $this->milople_helper->milople_isDefaultTabsEnabled();
            $milople_configKey = $milople_configMappings[$milople_name] ?? null;

            $milople_globalTitle = ($milople_configKey && $milople_isDefaultEnabled) ? $this->milople_helper->milople_getTitleConfig($milople_configKey) : null;
            $milople_globalHidden = ($milople_configKey && $milople_isDefaultEnabled) ? $this->milople_helper->milople_isHiddenConfig($milople_configKey) : false;
            $milople_globalSort = ($milople_configKey && $milople_isDefaultEnabled) ? (int) $this->milople_helper->milople_getSortConfig($milople_configKey) : null;
            $milople_globalContent = ($milople_configKey && $milople_isDefaultEnabled) ? $this->milople_helper->milople_getContentConfig($milople_configKey) : null;

            $milople_hasDbTab = isset($milople_dbTabsByAlias[$milople_alias]);

            if ($milople_globalHidden && !$milople_hasDbTab)
                continue;

            if ($milople_globalTitle) {
                $milople_childBlock->setData('title', $milople_globalTitle);
            }

            if ($milople_hasDbTab) {
                $milople_tab = $milople_dbTabsByAlias[$milople_alias];
                if ((int) $milople_tab['status'] === 0) {
                    unset($milople_dbTabsByAlias[$milople_alias]);
                    continue;
                }
                if ($milople_tab['title']) {
                    $milople_childBlock->setData('title', $milople_tab['title']);
                }
                if (!empty($milople_tab['content'])) {
                    $milople_childBlock->setTemplate('Milople_ProductTabs::core_override.phtml');
                    $milople_childBlock->setData('content', $this->milople_helper->milople_filterContent((string) $milople_tab['content']));
                }
                $milople_activeBlocks[] = ['name' => $milople_name, 'sort_order' => (int) $milople_tab['sort_order']];
                unset($milople_dbTabsByAlias[$milople_alias]);
                continue;
            }

            if ($milople_globalContent) {
                $milople_childBlock->setTemplate('Milople_ProductTabs::core_override.phtml');
                $milople_childBlock->setData('content', $this->milople_helper->milople_filterContent((string) $milople_globalContent));
            }

            $milople_sort = $milople_globalSort ?: (($milople_name == 'reviews.tab') ? 100 : (count($milople_activeBlocks) + 1) * 10);
            $milople_activeBlocks[] = ['name' => $milople_name, 'sort_order' => $milople_sort];
        }

        foreach ($milople_dbTabsByAlias as $milople_alias => $milople_tab) {
            if ($milople_tab['type'] == 'default' || (int) $milople_tab['status'] === 0) {
                continue;
            }

            $milople_blockType = \Magento\Framework\View\Element\Template::class;
            $milople_template = 'Milople_ProductTabs::tab_content.phtml';
            $milople_isProductList = false;
            $milople_isCrosssell = false;

            if ($milople_tab['type'] == 'related') {
                $milople_blockType = \Magento\Catalog\Block\Product\ProductList\Related::class;
                $milople_template = 'Magento_Catalog::product/list/items.phtml';
                $milople_isProductList = true;

            } elseif ($milople_tab['type'] == 'upsell') {
                $milople_blockType = \Magento\Catalog\Block\Product\ProductList\Upsell::class;
                $milople_template = 'Magento_Catalog::product/list/items.phtml';
                $milople_isProductList = true;

            } elseif ($milople_tab['type'] == 'crosssell') {
                $milople_blockType = \Milople\ProductTabs\Block\Product\ProductList\Crosssell::class;
                $milople_template = 'Milople_ProductTabs::product/list/crosssell.phtml';
                $milople_isCrosssell = true;
            }

            $milople_product = $milople_subject->getProduct();
            if (!$milople_product) {
                $milople_product = $this->milople_registry->registry('product') ?: $this->milople_registry->registry('current_product');
            }

            if ($milople_isProductList || $milople_isCrosssell) {
                if (!$milople_product) {
                    continue;
                }
            }

            $milople_childBlock = $milople_subject->getLayout()->createBlock($milople_blockType, $milople_alias);
            $milople_childBlock->setTemplate($milople_template);
            $milople_childBlock->setData('title', $milople_tab['title']);

            if ($milople_product) {
                $milople_childBlock->setProduct($milople_product);
            }

            $milople_childBlock->setData('layout_type', $this->milople_helper->milople_getLayoutType());

            if ($milople_isProductList) {
                $milople_childBlock->setData('type', $milople_tab['type']);
                $milople_childBlock->setData('view_model', $this->milople_preparePostData);

                try {
                    $milople_addToContainer = $milople_subject->getLayout()->createBlock(
                        \Magento\Catalog\Block\Product\ProductList\Item\Container::class,
                        $milople_alias . '.addto'
                    );
                    $milople_childBlock->setChild('addto', $milople_addToContainer);
                } catch (\Exception $milople_e) {
                }

            } elseif ($milople_isCrosssell) {
            } else {
                $milople_childBlock->setData('content', !empty($milople_tab['content'])
                    ? $this->milople_helper->milople_filterContent((string) $milople_tab['content'])
                    : '');
            }

            $milople_subject->setChild($milople_alias, $milople_childBlock);
            $milople_activeBlocks[] = ['name' => $milople_alias, 'sort_order' => (int) $milople_tab['sort_order']];
        }

        $milople_subject->setData('milople_tab_helper', $this->milople_helper);

        usort($milople_activeBlocks, function ($milople_a, $milople_b) {
            return $milople_a['sort_order'] <=> $milople_b['sort_order'];
        });

        return array_column($milople_activeBlocks, 'name');
    }
}