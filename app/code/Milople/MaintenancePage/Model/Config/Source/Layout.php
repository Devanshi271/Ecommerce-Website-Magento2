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
 * @package     Milople_MaintenancePage
 * @author      Milople Technologies
 * @link        https://www.milople.com/magento-2-maintenance-page.html
 * @copyright   Copyright (c) Milople Technologies Pvt. Ltd.
 *
 */

namespace Milople\MaintenancePage\Model\Config\Source;

/**
 * Layout Source
 */
class Layout implements \Magento\Framework\Data\OptionSourceInterface
{
    /**
     * Get options
     *
     * @return array
     */
    public function toOptionArray()
    {
        return [
            ['value' => '1column', 'label' => __('Default Layout')],
            ['value' => 'matrix', 'label' => __('Advanced Grid Matrix')],
            ['value' => 'floating', 'label' => __('Floating Glass Card')],
            ['value' => 'sidestrip', 'label' => __('Minimalist Sidestrip')]
        ];
    }
}




