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

namespace Milople\ProductTabs\Model\Source;

use Magento\Framework\Data\OptionSourceInterface;
use Milople\ProductTabs\Model\ResourceModel\Template\CollectionFactory;

class Template implements OptionSourceInterface
{
    protected $collectionFactory;

    /**
     * @param CollectionFactory $collectionFactory
     */
    public function __construct(CollectionFactory $collectionFactory)
    {
        $this->collectionFactory = $collectionFactory;
    }

    public function toOptionArray()
    {
        $options = [['value' => '', 'label' => __('-- Select Template --')]];
        $collection = $this->collectionFactory->create();
        $collection->addFieldToFilter('status', 1);
        foreach ($collection as $template) {
            $options[] = [
                'value' => $template->getId(),
                'label' => $template->getName()
            ];
        }
        return $options;
    }
}
