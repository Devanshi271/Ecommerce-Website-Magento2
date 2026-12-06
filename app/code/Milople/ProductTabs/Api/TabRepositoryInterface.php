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

namespace Milople\ProductTabs\Api;

use Milople\ProductTabs\Api\Data\TabInterface;
use Magento\Framework\Api\SearchCriteriaInterface;

interface TabRepositoryInterface
{
    public function milople_save(TabInterface $milople_tab);
    public function milople_getById($milople_tabId);
    public function milople_getList(SearchCriteriaInterface $milople_searchCriteria);
    public function milople_delete(TabInterface $milople_tab);
    public function milople_deleteById($milople_tabId);
}
