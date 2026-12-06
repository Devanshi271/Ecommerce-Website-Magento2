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

namespace Milople\ProductTabs\Ui\DataProvider\Product\Template;

use Magento\Ui\DataProvider\AbstractDataProvider;
use Milople\ProductTabs\Model\ResourceModel\Template\CollectionFactory;

class Form extends AbstractDataProvider
{
    protected $milople_collection;
    protected $milople_loadedData;

    /**
     * @param string $name
     * @param string $primaryFieldName
     * @param string $requestFieldName
     * @param CollectionFactory $milople_collectionFactory
     * @param array $meta
     * @param array $data
     */
    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        CollectionFactory $milople_collectionFactory,
        array $meta = [],
        array $data = []
    ) {
        $this->collection = $this->milople_collection = $milople_collectionFactory->create();
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
    }

    public function getData()
    {
        if (isset($this->milople_loadedData)) {
            return $this->milople_loadedData;
        }
        $milople_items = $this->collection->getItems();
        foreach ($milople_items as $milople_item) {
            $this->milople_loadedData[$milople_item->getId()] = $milople_item->getData();
        }
        return $this->milople_loadedData;
    }
}
