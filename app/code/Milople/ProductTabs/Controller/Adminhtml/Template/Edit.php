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
use Magento\Framework\View\Result\PageFactory;
use Milople\ProductTabs\Model\TemplateFactory;

class Edit extends Action
{
    const ADMIN_RESOURCE = 'Milople_ProductTabs::template';

    protected $resultPageFactory;
    protected $templateFactory;

    /**
     * @param Action\Context $context
     * @param PageFactory $resultPageFactory
     * @param TemplateFactory $templateFactory
     */
    public function __construct(
        Action\Context $context,
        PageFactory $resultPageFactory,
        TemplateFactory $templateFactory
    ) {
        parent::__construct($context);
        $this->resultPageFactory = $resultPageFactory;
        $this->templateFactory = $templateFactory;
    }

    public function execute()
    {
        $id = $this->getRequest()->getParam('template_id');
        $model = $this->templateFactory->create();

        if ($id) {
            $model->load($id);
            if (!$model->getId()) {
                $this->messageManager->addErrorMessage(__('This template no longer exists.'));
                return $this->resultRedirectFactory->create()->setPath('*/*/');
            }
        }

        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu('Milople_ProductTabs::template');
        $resultPage->getConfig()->getTitle()->prepend($id ? __('Edit Template') : __('New Template'));
        return $resultPage;
    }
}
