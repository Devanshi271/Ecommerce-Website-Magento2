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
use Milople\ProductTabs\Model\TabFactory;
use Milople\ProductTabs\Model\ResourceModel\Tab as TabResource;
use Milople\ProductTabs\Model\TemplateFactory;
use Milople\ProductTabs\Model\ResourceModel\Template as TemplateResource;
use Magento\Framework\Controller\Result\JsonFactory;

class ApplyTemplate extends Action
{
    const ADMIN_RESOURCE = 'Milople_ProductTabs::tab';

    protected $milople_templateFactory;
    protected $milople_templateResource;
    protected $milople_resultJsonFactory;

    /**
     * @param Context $milople_context
     * @param TemplateFactory $milople_templateFactory
     * @param TemplateResource $milople_templateResource
     * @param JsonFactory $milople_resultJsonFactory
     */
    public function __construct(
        Context $milople_context,
        TemplateFactory $milople_templateFactory,
        TemplateResource $milople_templateResource,
        JsonFactory $milople_resultJsonFactory
    ) {
        parent::__construct($milople_context);
        $this->milople_templateFactory = $milople_templateFactory;
        $this->milople_templateResource = $milople_templateResource;
        $this->milople_resultJsonFactory = $milople_resultJsonFactory;
    }

    public function execute()
    {
        $milople_templateId = (int) $this->getRequest()->getParam('template_id');
        $milople_result     = $this->milople_resultJsonFactory->create();

        if (!$milople_templateId) {
            return $milople_result->setData(['success' => false, 'message' => 'No template specified']);
        }

        $milople_template = $this->milople_templateFactory->create();
        $this->milople_templateResource->load($milople_template, $milople_templateId);

        if (!$milople_template->getId()) {
            return $milople_result->setData(['success' => false, 'message' => 'Template not found']);
        }

        return $milople_result->setData([
            'success' => true,
            'content' => $milople_template->getContent()
        ]);
    }
}
