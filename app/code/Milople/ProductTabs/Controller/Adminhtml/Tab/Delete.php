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
use Milople\ProductTabs\Model\TabRepository;

class Delete extends Action
{
    protected $tabRepository;

    /**
     * @param Context $context
     * @param TabRepository $tabRepository
     */
    public function __construct(
        Context $context,
        TabRepository $tabRepository
    ) {
        parent::__construct($context);
        $this->tabRepository = $tabRepository;
    }

    public function execute()
    {
        $id = $this->getRequest()->getParam('tab_id');
        $resultRedirect = $this->resultRedirectFactory->create();

        if ($id) {
            try {
                $this->tabRepository->milople_deleteById($id);
                $this->messageManager->addSuccessMessage(__('The tab has been deleted.'));
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage($e->getMessage());
                return $resultRedirect->setPath('*/*/edit', ['tab_id' => $id]);
            }
        }
        return $resultRedirect->setPath('*/*/');
    }
}