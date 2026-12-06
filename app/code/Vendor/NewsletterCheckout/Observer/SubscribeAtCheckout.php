<?php
namespace Vendor\NewsletterCheckout\Observer;

use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Event\Observer;
use Magento\Newsletter\Model\SubscriberFactory;
use Magento\Framework\App\RequestInterface;
use Psr\Log\LoggerInterface;

class SubscribeAtCheckout implements ObserverInterface
{
    protected $subscriberFactory;
    protected $request;
    protected $scopeConfig;
    protected $logger;

    public function __construct(
        SubscriberFactory $subscriberFactory,
        RequestInterface $request,
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig,
        LoggerInterface $logger
    ) {
        $this->subscriberFactory = $subscriberFactory;
        $this->request = $request;
        $this->scopeConfig = $scopeConfig;
        $this->logger = $logger;
    }

    public function execute(Observer $observer)
    {
        $this->logger->info('NewsletterCheckout Observer started'); 

        if (!$this->scopeConfig->isSetFlag('newslettercheckout/general/enabled')) {
            $this->logger->info('NewsletterCheckout is disabled in config');
            return;
        }

        $order = $observer->getEvent()->getOrder();
        $quote = $observer->getEvent()->getQuote();
        
        $isSubscribed = $this->request->getParam('is_subscribed');
        $this->logger->info('Request param is_subscribed: ' . var_export($isSubscribed, true)); // Using PSR logger

        if ($isSubscribed === null) {
            $body = $this->request->getContent();
            if ($body) {
                $data = json_decode($body, true);
                if (isset($data['paymentMethod']['extension_attributes']['is_subscribed'])) {
                    $isSubscribed = $data['paymentMethod']['extension_attributes']['is_subscribed'];
                    $this->logger->info('JSON body is_subscribed: ' . var_export($isSubscribed, true)); // Using PSR logger
                }
            }
        }
        
        if (!$isSubscribed && $quote && $quote->getPayment()) {
            $payment = $quote->getPayment();
            $extensionAttributes = $payment->getExtensionAttributes();
            if ($extensionAttributes && method_exists($extensionAttributes, 'getIsSubscribed')) {
                $isSubscribed = $extensionAttributes->getIsSubscribed();
                $this->logger->info('Extension attribute is_subscribed: ' . var_export($isSubscribed, true)); 
            }
        }

        if ($isSubscribed && $isSubscribed !== '0' && $isSubscribed !== 'false') {
            $email = ($order && $order->getCustomerEmail()) ? $order->getCustomerEmail() : ($quote ? $quote->getCustomerEmail() : null);
            $this->logger->info('Subscribing email: ' . $email); 
            
            if (!$email) {
                $this->logger->info('No email found in order or quote');
                return;
            }

            try {
                $subscriber = $this->subscriberFactory->create()->loadByEmail($email);
                
                if (!$subscriber->getId() || $subscriber->getStatus() != \Magento\Newsletter\Model\Subscriber::STATUS_SUBSCRIBED) {
                    $subscriber->subscribe($email);
                    $this->logger->info('Subscription call made for ' . $email);
                    
                    // Reload to get the created subscriber
                    $subscriber = $this->subscriberFactory->create()->loadByEmail($email);
                }

                if ($order) {
                    $firstName = $order->getBillingAddress() ? $order->getBillingAddress()->getFirstname() : $order->getCustomerFirstname();
                    $lastName = $order->getBillingAddress() ? $order->getBillingAddress()->getLastname() : $order->getCustomerLastname();

                    $subscriber->setCustomerFirstname($firstName);
                    $subscriber->setCustomerLastname($lastName);

                    if (!$order->getCustomerIsGuest() && $order->getCustomerId()) {
                        $subscriber->setCustomerId($order->getCustomerId());
                    }
                }

                $subscriber->save();
                $this->logger->info('Subscriber saved with status: ' . $subscriber->getStatus()); // Using PSR logger
            } catch (\Exception $e) {
                $this->logger->error('Error in NewsletterCheckout Observer: ' . $e->getMessage()); // Using PSR logger for errors
            }
        } else {
            $this->logger->info('Not subscribed or is_subscribed is ' . var_export($isSubscribed, true)); // Using PSR logger
        }
    }
}