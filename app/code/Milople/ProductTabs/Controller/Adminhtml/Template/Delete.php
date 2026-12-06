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
use Milople\ProductTabs\Model\TemplateFactory;

class Delete extends Action
{
    const ADMIN_RESOURCE = 'Milople_ProductTabs::template';

    protected $templateFactory;

    /**
     * @param Action\Context $context
     * @param TemplateFactory $templateFactory
     */
    public function __construct(
        Action\Context $context,
        TemplateFactory $templateFactory
    ) {
        parent::__construct($context);
        $this->templateFactory = $templateFactory;
    }

    public function execute()
    {
        $id = $this->getRequest()->getParam('template_id');
        $resultRedirect = $this->resultRedirectFactory->create();

        if ($id) {
            $model = $this->templateFactory->create();
            $model->load($id);
            try {
                $model->milople_delete();
                $this->messageManager->addSuccessMessage(__('The template has been deleted.'));
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage($e->getMessage());
            }
        }
        return $resultRedirect->setPath('*/*/');
    }
}
