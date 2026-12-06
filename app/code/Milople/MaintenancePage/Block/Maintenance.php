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
 * @package     Milople_MaintenancePage
 * @author      Milople Technologies
 * @link        https://www.milople.com/magento-2-maintenance-page.html
 * @copyright   Copyright (c) Milople Technologies Pvt. Ltd.
 *
 */

namespace Milople\MaintenancePage\Block;

use Magento\Framework\View\Element\Template;
use Milople\MaintenancePage\Helper\Data;

class Maintenance extends Template
{
    /**
     * @var Data
     */
    protected $milople_helper;

    /**
     * @var \Magento\Framework\Message\ManagerInterface
     */
    protected $milople_messageManager;

    /**
     * @param Template\Context $context
     * @param Data $helper
     * @param \Magento\Framework\Message\ManagerInterface $messageManager
     * @param array $data
     */
    public function __construct(
        Template\Context $context,
        Data $helper,
        \Magento\Framework\Message\ManagerInterface $messageManager,
        array $data = []
    ) {
        $this->milople_helper = $helper;
        $this->milople_messageManager = $messageManager;
        parent::__construct($context, $data);
    }

    /**
     * @return \Magento\Framework\Message\Collection
     */
    public function milople_getMessages()
    {
        return $this->milople_messageManager->getMessages(true);
    }

    /**
     * @return string
     */
    public function milople_getSteps()
    {
        return $this->milople_helper->milople_getProgressSteps();
    }

    /**
     * @return string
     */
    public function milople_getMaintenanceType()
    {
        return $this->milople_helper->milople_getMaintenanceType();
    }

    /**
     * @return \Magento\Framework\Phrase
     */
    public function milople_getMaintenanceStatusMessage()
    {
        $milople_type = $this->milople_getMaintenanceType();
        switch ($milople_type) {
            case 'server':
                return __('We are upgrading our servers for better performance.');
            case 'security':
                return __('Applying important security updates.');
            case 'feature':
                return __('We are launching exciting new features!');
            default:
                return __('We are under maintenance.');
        }
    }

    /**
     * @return Data
     */
    public function milople_getHelper()
    {
        return $this->milople_helper;
    }
}