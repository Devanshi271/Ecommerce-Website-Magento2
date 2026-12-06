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
 * Factory class for @see \Milople\ProductTabs\Model\Tab
 */
class TabFactory
{
    private $context;
    private $registry;
    private $formFactory;
    private $localeDate;
    private $condCombineFactory;
    private $condProdCombineF;
    private $resource;
    private $resourceCollection;

    public function __construct(
        \Magento\Framework\Model\Context $context,
        \Magento\Framework\Registry $registry,
        \Magento\Framework\Data\FormFactory $formFactory,
        \Magento\Framework\Stdlib\DateTime\TimezoneInterface $localeDate,
        \Magento\Rule\Model\Condition\CombineFactory $condCombineFactory,
        \Magento\CatalogRule\Model\Rule\Condition\CombineFactory $condProdCombineF,
        \Magento\Framework\Model\ResourceModel\AbstractResource $resource = null,
        \Magento\Framework\Data\Collection\AbstractDb $resourceCollection = null
    ) {
        $this->context = $context;
        $this->registry = $registry;
        $this->formFactory = $formFactory;
        $this->localeDate = $localeDate;
        $this->condCombineFactory = $condCombineFactory;
        $this->condProdCombineF = $condProdCombineF;
        $this->resource = $resource;
        $this->resourceCollection = $resourceCollection;
    }

    public function create(array $data = []): \Milople\ProductTabs\Model\Tab
    {
        return new \Milople\ProductTabs\Model\Tab(
            $this->context,
            $this->registry,
            $this->formFactory,
            $this->localeDate,
            $this->condCombineFactory,
            $this->condProdCombineF,
            $this->resource,
            $this->resourceCollection,
            $data
        );
    }
}
