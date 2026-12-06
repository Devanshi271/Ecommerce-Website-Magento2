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

namespace Milople\MaintenancePage\Controller\Index;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Exception\LocalizedException;
use Magento\Newsletter\Model\Subscriber;
use Magento\Framework\Validator\EmailAddress as EmailValidator;

class Subscribe extends Action
{
    /**
     * @var Subscriber
     */
    protected $milople_subscriber;

    /**
     * @var EmailValidator
     */
    protected $milople_emailValidator;

    /**
     * @param Context $context
     * @param Subscriber $subscriber
     * @param EmailValidator $emailValidator
     */
    public function __construct(
        Context $context,
        Subscriber $subscriber,
        EmailValidator $emailValidator
    ) {
        $this->milople_subscriber   = $subscriber;
        $this->milople_emailValidator = $emailValidator;
        parent::__construct($context);
    }

    /**
     * Subscribe to newsletter
     *
     * @return \Magento\Framework\Controller\Result\Redirect
     */
    public function execute()
    {
        $milople_email = (string)$this->getRequest()->getParam('email');
        $milople_resultRedirect = $this->resultRedirectFactory->create();
        $milople_resultRedirect->setPath('maintenance/index/index');

        if (!$milople_email || !$this->milople_emailValidator->isValid($milople_email)) {
            $this->messageManager->addErrorMessage(__('Please enter a valid email address.'));
            return $milople_resultRedirect;
        }

        try {
            $this->milople_subscriber->loadByEmail($milople_email);

            if ($this->milople_subscriber->getId() && $this->milople_subscriber->isSubscribed()) {
                $this->messageManager->addNoticeMessage(__('This email address is already subscribed.'));
                return $milople_resultRedirect;
            }

            $milople_status = $this->milople_subscriber->subscribe($milople_email);

            if ($milople_status == Subscriber::STATUS_NOT_ACTIVE) {
                $this->messageManager->addSuccessMessage(
                    __('A confirmation request has been sent for your subscription.')
                );
            } else {
                $this->messageManager->addSuccessMessage(__('Thank you for the subscription!'));
            }
        } catch (LocalizedException $milople_e) {
            $this->messageManager->addErrorMessage($milople_e->getMessage());
        } catch (\Exception $milople_e) {
            $this->messageManager->addExceptionMessage($milople_e, __('Something went wrong with the subscription.'));
        }

        return $milople_resultRedirect;
    }
}