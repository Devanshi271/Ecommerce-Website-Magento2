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

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;
use Milople\ProductTabs\Model\TabFactory;

class Edit extends Action
{
    protected $resultPageFactory;
    protected $tabFactory;

    /**
     * @param Context $context
     * @param PageFactory $resultPageFactory
     * @param TabFactory $tabFactory
     */
    public function __construct(
        Context $context,
        PageFactory $resultPageFactory,
        TabFactory $tabFactory
    ) {
        parent::__construct($context);
        $this->resultPageFactory = $resultPageFactory;
        $this->tabFactory = $tabFactory;
    }

    public function execute()
    {
        $id = $this->getRequest()->getParam('tab_id');
        $model = $this->tabFactory->create();

        if ($id) {
            $model->load($id);
            if (!$model->getId()) {
                $this->messageManager->addErrorMessage(__('This tab no longer exists.'));
                $resultRedirect = $this->resultRedirectFactory->create();
                return $resultRedirect->setPath('*/*/');
            }
        }

        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu('Milople_ProductTabs::tab');
        $resultPage->getConfig()->getTitle()->prepend($model->getId() ? $model->getTitle() : __('New Tab'));

        return $resultPage;
    }
}
