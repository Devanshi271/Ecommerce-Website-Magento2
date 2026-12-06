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

namespace Milople\ProductTabs\Block\Product;

use Magento\Framework\View\Element\Template;
use Milople\ProductTabs\Model\ResourceModel\Tab\CollectionFactory;

class Tabs extends Template
{
    protected $collectionFactory;

    /**
     * @param Template\Context $context
     * @param \Milople\ProductTabs\Model\ResourceModel\Tab\CollectionFactory $collectionFactory
     * @param array $data
     */
    public function __construct(
        Template\Context $context,
        \Milople\ProductTabs\Model\ResourceModel\Tab\CollectionFactory $collectionFactory,
        array $data = []
    ) {
        $this->collectionFactory = $collectionFactory;
        parent::__construct($context, $data);
    }

    public function milople_getTabs()
    {
        return $this->collectionFactory->create()
            ->addFieldToFilter('is_active', 1)
            ->setOrder('sort_order', 'ASC');
    }
}