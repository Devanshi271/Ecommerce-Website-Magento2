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

/**
 * Factory class for @see \Milople\ProductTabs\Model\Template
 */
class TemplateFactory
{
    private $context;
    private $registry;
    private $resource;
    private $resourceCollection;

    public function __construct(
        \Magento\Framework\Model\Context $context,
        \Magento\Framework\Registry $registry,
        \Magento\Framework\Model\ResourceModel\AbstractResource $resource = null,
        \Magento\Framework\Data\Collection\AbstractDb $resourceCollection = null
    ) {
        $this->context = $context;
        $this->registry = $registry;
        $this->resource = $resource;
        $this->resourceCollection = $resourceCollection;
    }

    public function create(array $data = []): \Milople\ProductTabs\Model\Template
    {
        return new \Milople\ProductTabs\Model\Template(
            $this->context,
            $this->registry,
            $this->resource,
            $this->resourceCollection,
            $data
        );
    }
}