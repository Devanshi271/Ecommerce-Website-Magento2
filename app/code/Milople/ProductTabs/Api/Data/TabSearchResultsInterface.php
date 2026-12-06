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

namespace Milople\ProductTabs\Api\Data;

use Magento\Framework\Api\SearchResultsInterface;

interface TabSearchResultsInterface extends SearchResultsInterface
{
    /**
     * @return \Milople\ProductTabs\Api\Data\TabInterface[]
     */
    public function getItems();

    /**
     * @param \Milople\ProductTabs\Api\Data\TabInterface[] $items
     * @return $this
     */
    public function setItems(array $items);
}
