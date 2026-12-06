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

namespace Milople\ProductTabs\Model\Rule;

class ConditionFactory
{
    /**
     * @var \Magento\Rule\Model\ConditionFactory
     */
    protected $milople_conditionFactory;

    /**
     * @param \Magento\Rule\Model\ConditionFactory $milople_conditionFactory
     */
    public function __construct(\Magento\Rule\Model\ConditionFactory $milople_conditionFactory)
    {
        $this->milople_conditionFactory = $milople_conditionFactory;
    }

    /**
     * Create condition object
     *
     * @param string $milople_type
     * @param array $milople_data
     * @return mixed
     */
    public function create($milople_type, array $milople_data = [])
    {
        return $this->milople_conditionFactory->create($milople_type, $milople_data);
    }
}
