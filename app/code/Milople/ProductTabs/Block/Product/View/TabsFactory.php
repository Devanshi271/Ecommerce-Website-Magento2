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

/**
 * Factory class for @see \Milople\ProductTabs\Block\Product\View\Tabs
 */
class TabsFactory
{
    protected $context;
    protected $collectionFactory;
    protected $productRepository;
    protected $registry;
    protected $customerSession;
    protected $filterProvider;

    public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        \Milople\ProductTabs\Model\ResourceModel\Tab\CollectionFactory $collectionFactory,
        \Magento\Catalog\Api\ProductRepositoryInterface $productRepository,
        \Magento\Framework\Registry $registry,
        \Magento\Customer\Model\Session $customerSession,
        \Magento\Cms\Model\Template\FilterProvider $filterProvider
    ) {
        $this->context = $context;
        $this->collectionFactory = $collectionFactory;
        $this->productRepository = $productRepository;
        $this->registry = $registry;
        $this->customerSession = $customerSession;
        $this->filterProvider = $filterProvider;
    }

    public function create(array $data = []): \Milople\ProductTabs\Block\Product\View\Tabs
    {
        return new \Milople\ProductTabs\Block\Product\View\Tabs(
            $this->context,
            $this->collectionFactory,
            $this->productRepository,
            $this->registry,
            $this->customerSession,
            $this->filterProvider,
            $data
        );
    }
}
