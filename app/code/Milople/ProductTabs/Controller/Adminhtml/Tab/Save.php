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
use Milople\ProductTabs\Model\TabFactory;
use Magento\Framework\Exception\LocalizedException;

class Save extends Action
{
    const ADMIN_RESOURCE = 'Milople_ProductTabs::tab';

    /**
     * @var TabRepository
     */
    protected TabRepository $tabRepository;

    /**
     * @var TabFactory
     */
    protected $tabFactory;

    /**
     * @var \Psr\Log\LoggerInterface
     */
    protected \Psr\Log\LoggerInterface $logger;

    /**
     * @param Context $context
     * @param TabRepository $tabRepository
     * @param TabFactory $tabFactory
     * @param \Psr\Log\LoggerInterface $logger
     */
    public function __construct(
        Context $context,
        TabRepository $tabRepository,
        TabFactory $tabFactory,
        \Psr\Log\LoggerInterface $logger
    ) {
        parent::__construct($context);
        $this->tabRepository = $tabRepository;
        $this->tabFactory = $tabFactory;
        $this->logger = $logger;
    }

    public function execute()
    {
        $data = $this->getRequest()->getPostValue();
        $resultRedirect = $this->resultRedirectFactory->create();

        if ($data) {
            if (isset($data['data']) && is_array($data['data'])) {
                $data = array_merge($data, $data['data']);
            }

            $id = $this->getRequest()->getParam('tab_id');
            if (!$id && isset($data['tab_id'])) {
                $id = $data['tab_id'];
            }

            $model = $this->tabFactory->create();
            if ($id) {
                try {
                    $model = $this->tabRepository->milople_getById($id);
                } catch (\Exception $e) {
                    $this->messageManager->addErrorMessage(__('This tab no longer exists.'));
                    return $resultRedirect->setPath('*/*/');
                }
            }

            $dbFields = [
                'tab_id',
                'title',
                'content',
                'status',
                'sort_order',
                'layout_type',
                'tab_type',
                'store_ids',
                'customer_group_ids',
                'product_ids',
                'category_ids',
                'conditions_serialized',
                'alias',
                'select_template'
            ];

            foreach (array_keys($data) as $key) {
                if (!in_array($key, $dbFields) && !in_array($key, ['rule', 'conditions'])) {
                    unset($data[$key]);
                }
            }

            if (isset($data['tab_type']) && in_array($data['tab_type'], ['related', 'upsell', 'crosssell'])) {
                $data['content'] = '';
                $data['select_template'] = '';
            }

            if (isset($data['tab_type']) && $data['tab_type'] === 'html') {
                if (!isset($data['content']) || trim((string)$data['content']) === '') {
                    $this->messageManager->addErrorMessage(__('Tab Content is compulsory for Custom Content (HTML) tab type.'));
                    if ($id) {
                        return $resultRedirect->setPath('*/*/edit', ['tab_id' => $id]);
                    }
                    return $resultRedirect->setPath('*/*/newAction');
                }
            }

            if (isset($data['tab_id']) && empty($data['tab_id'])) {
                unset($data['tab_id']);
            }

            $model->addData($data);

            if (isset($data['conditions'])) {
                $model->loadPost($data);
            } elseif (isset($data['rule']['conditions'])) {
                $model->loadPost($data['rule']);
            }

            try {
                $this->tabRepository->milople_save($model);
                $this->messageManager->addSuccessMessage(__('You saved the tab.'));
                $this->_getSession()->setFormData(false);
                if ($this->getRequest()->getParam('back')) {
                    return $resultRedirect->setPath('*/*/edit', ['tab_id' => $model->getId()]);
                }
                return $resultRedirect->setPath('*/*/');
            } catch (LocalizedException $e) {
                $this->messageManager->addErrorMessage($e->getMessage());
                $this->_getSession()->setFormData($data);
            } catch (\Exception $e) {
                $this->logger->critical('ProductTabs Save Exception: ' . $e->getMessage());
                $this->messageManager->addExceptionMessage($e, __('Something went wrong while saving the tab.'));
                $this->_getSession()->setFormData($data);
            }

            if ($id) {
                return $resultRedirect->setPath('*/*/edit', ['tab_id' => $id]);
            }
            return $resultRedirect->setPath('*/*/newAction');
        }
        return $resultRedirect->setPath('*/*/');
    }
}