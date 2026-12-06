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
use Magento\Framework\Controller\Result\JsonFactory;
use Milople\ProductTabs\Model\TemplateFactory;

class GetContent extends Action
{
    const ADMIN_RESOURCE = 'Milople_ProductTabs::tab';

    protected $resultJsonFactory;
    protected $templateFactory;

    public function __construct(
        Action\Context $context,
        JsonFactory $resultJsonFactory,
        TemplateFactory $templateFactory
    ) {
        parent::__construct($context);
        $this->resultJsonFactory = $resultJsonFactory;
        $this->templateFactory = $templateFactory;
    }

    public function execute()
    {
        $templateId = (int) $this->getRequest()->getParam('template_id');

        $result = $this->resultJsonFactory->create();

        if (!$templateId) {
            return $result->setData(['success' => false]);
        }

        $model = $this->templateFactory->create();
        $model->load($templateId);

        if (!$model->getId()) {
            return $result->setData(['success' => false]);
        }

        return $result->setData([
            'success' => true,
            'content' => $model->getContent()
        ]);
    }
}