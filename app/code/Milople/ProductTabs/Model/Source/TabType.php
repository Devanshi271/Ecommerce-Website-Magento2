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

class TabType implements OptionSourceInterface
{
    public function toOptionArray()
    {
        return [
            ['value' => 'html', 'label' => __('Custom Content (HTML)')],
            ['value' => 'related', 'label' => __('Related Products')],
            ['value' => 'upsell', 'label' => __('Upsell Products')],
            ['value' => 'crosssell', 'label' => __('Cross-sell Products')],
            ['value' => 'default', 'label' => __('Core Magento Tab (Alias)')]
        ];
    }
}
