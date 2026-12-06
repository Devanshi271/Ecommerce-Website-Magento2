<?php
namespace Vendor\NewsletterCheckout\Model;

use Magento\Checkout\Model\ConfigProviderInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;

class ConfigProvider implements ConfigProviderInterface
{
    protected $scopeConfig;

    public function __construct(ScopeConfigInterface $scopeConfig)
    {
        $this->scopeConfig = $scopeConfig;
    }

    public function getConfig()
    {
        $enabled = $this->scopeConfig->isSetFlag('newslettercheckout/general/enabled');
        $label = $this->scopeConfig->getValue('newslettercheckout/general/label') ?: __('Subscribe to our newsletter');
        
        return [
            'newsletterCheckout' => [
                'enabled' => (bool)$enabled,
                'label' => (string)$label
            ]
        ];
    }
}
