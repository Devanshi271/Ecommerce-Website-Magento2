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

namespace Milople\ProductTabs\Controller\Adminhtml\Template;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Milople\ProductTabs\Model\Template;

class Save extends Action
{
    const ADMIN_RESOURCE = 'Milople_ProductTabs::template';

    /**
     * @var Template
     */
    protected Template $templateModel;

    /**
     * @param Context $context
     * @param Template $templateModel
     */
    public function __construct(
        Context $context,
        Template $templateModel
    ) {
        parent::__construct($context);
        $this->templateModel = $templateModel;
    }

    public function execute()
    {
        $data = $this->getRequest()->getPostValue();
        $resultRedirect = $this->resultRedirectFactory->create();

        if ($data) {
            if (isset($data['data']) && is_array($data['data'])) {
                $data = array_merge($data, $data['data']);
            }

            $id = $this->getRequest()->getParam('template_id');
            if (!$id && isset($data['template_id'])) {
                $id = $data['template_id'];
            }

            $model = clone $this->templateModel;

            if ($id) {
                $model->load($id);
                if (!$model->getId()) {
                    $this->messageManager->addErrorMessage(__('This template no longer exists.'));
                    return $resultRedirect->setPath('*/*/');
                }
            }

            if (isset($data['template_id']) && empty($data['template_id'])) {
                unset($data['template_id']);
            }

            $model->addData($data);

            try {
                $model->milople_save();
                $this->messageManager->addSuccessMessage(__('The template has been saved.'));
                $this->_getSession()->setFormData(false);
                if ($this->getRequest()->getParam('back')) {
                    return $resultRedirect->setPath('*/*/edit', ['template_id' => $model->getId()]);
                }
                return $resultRedirect->setPath('*/*/');
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage($e->getMessage());
                $this->_getSession()->setFormData($data);
            }

            if ($id) {
                return $resultRedirect->setPath('*/*/edit', ['template_id' => $id]);
            }
            return $resultRedirect->setPath('*/*/newAction');
        }
        return $resultRedirect->setPath('*/*/');
    }
}