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

namespace Milople\ProductTabs\Controller\Adminhtml\Tab;

use Magento\Rule\Model\Condition\AbstractCondition;

class NewConditionHtml extends \Magento\Backend\App\Action
{
    /**
     * @var \Milople\ProductTabs\Model\TabFactory
     */
    protected $milople_tabFactory;

    /**
     * @var \Milople\ProductTabs\Model\Rule\ConditionFactory
     */
    protected $milople_conditionFactory;

    /**
     * @param \Magento\Backend\App\Action\Context $milople_context
     * @param \Milople\ProductTabs\Model\TabFactory $milople_tabFactory
     * @param \Milople\ProductTabs\Model\Rule\ConditionFactory $milople_conditionFactory
     */
    public function __construct(
        \Magento\Backend\App\Action\Context $milople_context,
        \Milople\ProductTabs\Model\TabFactory $milople_tabFactory,
        \Milople\ProductTabs\Model\Rule\ConditionFactory $milople_conditionFactory
    ) {
        parent::__construct($milople_context);
        $this->milople_tabFactory = $milople_tabFactory;
        $this->milople_conditionFactory = $milople_conditionFactory;
    }

    /**
     * New condition html action
     *
     * @return void
     */
    public function execute()
    {
        $id = $this->getRequest()->getParam('id');
        $formNamespace = $this->getRequest()->getParam('form_namespace');
        $typeArr = explode('|', str_replace('-', '/', $this->getRequest()->getParam('type')));
        $type = $typeArr[0];

        $model = $this->milople_conditionFactory->create($type)
            ->setId($id)
            ->setType($type)
            ->setRule($this->milople_tabFactory->create())
            ->setPrefix('conditions');

        if (!empty($typeArr[1])) {
            $model->setAttribute($typeArr[1]);
        }

        if ($model instanceof AbstractCondition) {
            $model->setJsFormObject($this->getRequest()->getParam('form'));
            $model->setFormName($formNamespace);
            $html = $model->asHtmlRecursive();
        } else {
            $html = '';
        }
        $this->getResponse()->setBody($html);
    }
}
