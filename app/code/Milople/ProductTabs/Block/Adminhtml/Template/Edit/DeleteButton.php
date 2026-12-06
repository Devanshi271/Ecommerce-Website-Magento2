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

namespace Milople\ProductTabs\Block\Adminhtml\Template\Edit;

use Magento\Framework\View\Element\UiComponent\Control\ButtonProviderInterface;
use Magento\Backend\Block\Widget\Context;

class DeleteButton implements ButtonProviderInterface
{
    protected $context;
    protected $request;

    /**
     * @param Context $context
     * @param \Magento\Framework\App\RequestInterface $request
     */
    public function __construct(
        Context $context,
        \Magento\Framework\App\RequestInterface $request
    ) {
        $this->context = $context;
        $this->request = $request;
    }

    public function getButtonData()
    {
        $id = $this->request->getParam('template_id');
        if (!$id) {
            return [];
        }
        return [
            'label' => __('Delete Template'),
            'class' => 'delete',
            'id' => 'template-edit-delete-button',
            'on_click' => 'deleteConfirm(\'' . __('Are you sure you want to do this?') . '\', \'' . $this->getDeleteUrl($id) . '\')',
            'sort_order' => 20,
        ];
    }

    public function getDeleteUrl($id)
    {
        return $this->context->getUrlBuilder()->getUrl('producttabs/template/delete', ['template_id' => $id]);
    }
}
