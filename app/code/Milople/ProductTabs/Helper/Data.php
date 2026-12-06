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

namespace Milople\ProductTabs\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Store\Model\ScopeInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;

class Data extends AbstractHelper implements ArgumentInterface
{
    const XML_PATH_GENERAL_ENABLE = 'producttabs/license_status_group/enable';
    const XML_PATH_TAB_TITLE_DESC = 'producttabs/default_tabs_rename/description_title';
    const XML_PATH_TAB_HIDE_DESC = 'producttabs/default_tabs/description_hide';
    const XML_PATH_TAB_TITLE_ADD = 'producttabs/default_tabs_rename/additional_title';
    const XML_PATH_TAB_HIDE_ADD = 'producttabs/default_tabs/additional_hide';
    const XML_PATH_TAB_TITLE_REV = 'producttabs/default_tabs_rename/reviews_title';
    const XML_PATH_TAB_HIDE_REV = 'producttabs/default_tabs/reviews_hide';
    const XML_PATH_DEFAULT_TABS_ENABLE = 'producttabs/default_tabs/enable';

    const XML_PATH_GENERAL_LAYOUT = 'producttabs/general/layout';

    protected $milople_filterProvider;

    /**
     * @var \Magento\Store\Model\StoreManagerInterface
     */
    protected $milople_storeManager;

    /**
     * @param \Magento\Framework\App\Helper\Context $context
     * @param \Magento\Cms\Model\Template\FilterProvider $milople_filterProvider
     * @param \Magento\Store\Model\StoreManagerInterface $milople_storeManager
     */
    public function __construct(
        \Magento\Framework\App\Helper\Context $context,
        \Magento\Cms\Model\Template\FilterProvider $milople_filterProvider,
        \Magento\Store\Model\StoreManagerInterface $milople_storeManager
    ) {
        parent::__construct($context);
        $this->milople_filterProvider = $milople_filterProvider;
        $this->milople_storeManager = $milople_storeManager;
    }

    /**
     * Licensing Logic - Check entry
     */
    public function milople_checkEntry($milople_domain, $milople_serial)
    {
        $milople_key = sha1(base64_decode('TTJQcm9kdWN0VGFicw=='));
        if (sha1($milople_key . $milople_domain) == $milople_serial) {
            return true;
        }
        return false;
    }

    /**
     * Licensing Logic - Get domain
     */
    public function milople_getDomain()
    {
        $milople_domain = $this->_request->getServer('SERVER_NAME');
        $milople_temp = explode('.', $milople_domain);
        $milople_exceptions = array('co.uk', 'com.au', 'com.hk', 'co.nz', 'co.in', 'com.sg');
        $milople_count = count($milople_temp);
        if ($milople_count === 1) {
            return $milople_domain;
        }
        $milople_last = $milople_temp[($milople_count - 2)] . '.' . $milople_temp[($milople_count - 1)];
        if (in_array($milople_last, $milople_exceptions)) {
            $milople_new_domain = $milople_temp[($milople_count - 3)] . '.' . $milople_temp[($milople_count - 2)] . '.' . $milople_temp[($milople_count - 1)];
        } else {
            $milople_new_domain = $milople_temp[($milople_count - 2)] . '.' . $milople_temp[($milople_count - 1)];
        }

        return $milople_new_domain;
    }

    /**
     * Licensing Logic - Can run
     */
    public function milople_canRun($milople_temp = '')
    {
        $milople_domain = (string) $this->_request->getServer('SERVER_NAME');
        if (
            $milople_domain == "localhost" ||
            $milople_domain == "127.0.0.1" ||
            str_ends_with($milople_domain, '.test') ||
            str_ends_with($milople_domain, '.local') ||
            str_ends_with($milople_domain, '.dev') ||
            str_contains($milople_domain, 'magento.com') ||
            str_contains($milople_domain, 'xampp')
        ) {
            return true;
        }
        if ($milople_temp == '') {
            $milople_temp = $this->scopeConfig->getValue('producttabs/license_status_group/serial_key', \Magento\Store\Model\ScopeInterface::SCOPE_STORE);
        }
        $milople_url = $this->milople_storeManager->getStore()->getBaseUrl();
        $milople_parsedUrl = parse_url($milople_url);
        $milople_host = isset($milople_parsedUrl['host']) ? explode('.', $milople_parsedUrl['host']) : [];
        $milople_subdomains = array_slice($milople_host, 0, count($milople_host) - 2);
        if (count($milople_subdomains) && ($milople_subdomains[0] == 'test' || $milople_subdomains[0] == 'demo' || $milople_subdomains[0] == 'dev')) {
            return true;
        }
        $milople_original = $this->milople_checkEntry($milople_domain, $milople_temp);
        $milople_wildcard = $this->milople_checkEntry($this->milople_getDomain(), $milople_temp);
        if (!$milople_original && !$milople_wildcard) {
            return false;
        }
        return true;
    }

    /**
     * Licensing Logic - License violation message for frontend
     */
    public function milople_getLicenseMessage()
    {
        return base64_decode('PGRpdj5MaWNlbnNlIG9mIDxiPk1pbG9wbGUgUHJvZHVjdCBUYWJzPC9iPiBleHRlbnNpb24gaGFzIGJlZW4gdmlvbGF0ZWQuIFRvIGdldCBzZXJpYWwga2V5IHBsZWFzZSBjb250YWN0IHVzIG9uIDxiPmh0dHBzOi8vd3d3Lm1pbG9wbGUuY29tL21hZ2VudG8tZXh0ZW5zaW9ucy9jb250YWN0cy88L2I=');
    }

    /**
     * Licensing Logic - License violation message for admin
     */
    public function milople_getLicenseAdminMessage()
    {
        return base64_decode('PGRpdj5MaWNlbnNlIG9mIDxiPk1pbG9wbGUgUHJvZHVjdCBUYWJzPC9iPiBleHRlbnNpb24gaGFzIGJlZW4gdmlvbGF0ZWQuIFRvIGdldCBzZXJpYWwga2V5IHBsZWFzZSBjb250YWN0IHVzIG9uIDxiPmh0dHBzOi8vd3d3Lm1pbG9wbGUuY29tL21hZ2VudG8tZXh0ZW5zaW9ucy9jb250YWN0cy88L2I=');
    }

    public function milople_getLayoutType($milople_store = null)
    {
        return $this->scopeConfig->getValue(self::XML_PATH_GENERAL_LAYOUT, ScopeInterface::SCOPE_STORE, $milople_store) ?: 'tabs';
    }

    public function milople_isEnabled($milople_store = null)
    {
        return $this->scopeConfig->isSetFlag(self::XML_PATH_GENERAL_ENABLE, ScopeInterface::SCOPE_STORE, $milople_store) && $this->milople_canRun();
    }

    public function milople_isDefaultTabsEnabled($milople_store = null)
    {
        return $this->scopeConfig->isSetFlag(self::XML_PATH_DEFAULT_TABS_ENABLE, ScopeInterface::SCOPE_STORE, $milople_store);
    }

    public function milople_getTitleConfig($milople_field, $milople_store = null)
    {
        return $this->scopeConfig->getValue('producttabs/default_tabs_rename/' . $milople_field . '_title', ScopeInterface::SCOPE_STORE, $milople_store);
    }

    public function milople_isHiddenConfig($milople_field, $milople_store = null)
    {
        return $this->scopeConfig->isSetFlag('producttabs/default_tabs/' . $milople_field . '_hide', ScopeInterface::SCOPE_STORE, $milople_store);
    }

    public function milople_getSortConfig($milople_field, $milople_store = null)
    {
        return $this->scopeConfig->getValue('producttabs/default_tabs_sort/' . $milople_field . '_sort', ScopeInterface::SCOPE_STORE, $milople_store);
    }

    public function milople_getContentConfig($milople_field, $milople_store = null)
    {
        return $this->scopeConfig->getValue('producttabs/default_tabs_content/' . $milople_field . '_content', ScopeInterface::SCOPE_STORE, $milople_store);
    }

    public function milople_filterContent($milople_content)
    {
        return $this->milople_filterProvider->getPageFilter()->filter((string) ($milople_content ?? ''));
    }

    /**
     * Create a slug from a string
     *
     * @param string $milople_text
     * @return string
     */
    public function milople_slugify($milople_text)
    {
        if (empty($milople_text)) {
            return '';
        }
        return strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', (string)$milople_text), '-'));
    }
}
