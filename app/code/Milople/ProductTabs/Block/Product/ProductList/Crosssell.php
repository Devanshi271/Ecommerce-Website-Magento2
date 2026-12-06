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

namespace Milople\ProductTabs\Block\Product\ProductList;

use Magento\Catalog\Block\Product\AbstractProduct;
use Magento\Catalog\Block\Product\Context;
use Magento\Catalog\Model\Product\LinkFactory;
class Crosssell extends AbstractProduct
{
    protected $linkFactory;
    protected $itemCollection;
    protected $catalogProductVisibility;

    /**
     * @param Context $context
     * @param \Magento\Catalog\Model\Product\LinkFactory $linkFactory
     * @param \Magento\Catalog\Model\Product\Visibility $catalogProductVisibility
     * @param array $data
     */
    public function __construct(
        Context $context,
        \Magento\Catalog\Model\Product\LinkFactory $linkFactory,
        \Magento\Catalog\Model\Product\Visibility $catalogProductVisibility,
        array $data = []
    ) {
        $this->linkFactory = $linkFactory;
        $this->catalogProductVisibility = $catalogProductVisibility;
        parent::__construct($context, $data);
    }

    /**
     * Get crosssell product collection for the CURRENT product (not cart)
     */
    public function getItemCollection()
    {
        if ($this->itemCollection === null) {
            $product = $this->getProduct();
            if (!$product || !$product->getId()) {
                $this->itemCollection = [];
                return $this->itemCollection;
            }

            $link = $this->linkFactory->create([
                'data' => [
                    'link_type_id' =>
                        \Magento\Catalog\Model\Product\Link::LINK_TYPE_CROSSSELL
                ]
            ]);

            $collection = $link->getProductCollection()
                ->setIsStrongMode()
                ->setProduct($product);

            $collection->addAttributeToSelect(
                $this->_catalogConfig->getProductAttributes()
            );
            $collection->addAttributeToFilter('status', 1);
            $collection->setVisibility(
                $this->catalogProductVisibility->getVisibleInCatalogIds()
            );
            $collection->load();

            $this->itemCollection = $collection;
        }

        return $this->itemCollection;
    }

    public function getItemCount()
    {
        return count($this->getItemCollection());
    }
}