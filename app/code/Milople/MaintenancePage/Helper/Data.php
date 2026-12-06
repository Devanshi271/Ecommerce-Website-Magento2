<?php
/**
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
 */

namespace Milople\MaintenancePage\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Store\Model\ScopeInterface;
use Magento\Framework\Stdlib\DateTime\DateTime;
use Magento\Framework\UrlInterface;
use \AllowDynamicProperties;

#[AllowDynamicProperties]
class Data extends AbstractHelper
{
    /**
     * @var DateTime
     */
    protected $milople_date;

    /**
     * @var UrlInterface
     */
    protected $milople_urlBuilder;
    
    /**
     * @var \Magento\Store\Model\StoreManagerInterface
     */
    protected $milople_storeManager;

    /**
     * @param \Magento\Framework\App\Helper\Context $context
     * @param DateTime $date
     * @param \Magento\Store\Model\StoreManagerInterface $storeManager
     */
    public function __construct(
        \Magento\Framework\App\Helper\Context $context,
        DateTime $date,
        \Magento\Store\Model\StoreManagerInterface $storeManager
    ) {
        $this->milople_date = $date;
        $this->milople_storeManager = $storeManager;
        $this->milople_urlBuilder = $context->getUrlBuilder();
        parent::__construct($context);
    }

    /**
     * @return bool
     */
    public function milople_isMaintenanceEnabled()
    {
        if (!$this->milople_canRun()) {
            return false;
        }
        $milople_enabled = $this->scopeConfig->getValue('maintenance_page/license_status_group/enabled', ScopeInterface::SCOPE_STORE);
        if (!$milople_enabled) {
            return false;
        }

        $milople_endTime = $this->milople_getEndDate();
        $milople_currentTime = $this->milople_date->timestamp();

        if ($milople_endTime && $milople_currentTime > strtotime($milople_endTime)) {
            return false;
        }

        return true;
    }

    /**
     * Licensing Logic - Check entry
     */
    public function milople_checkEntry($milople_domain, $milople_serial)
    {
        $milople_key = sha1(base64_decode('TTJNYWludGVuYW5jZQ==')); // Maintenance base64: TTJNYWludGVuYW5jZQ==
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
        $milople_domain = (string)$this->_request->getServer('SERVER_NAME');
        $milople_remoteAddr = $this->_request->getServer('REMOTE_ADDR');

        if ($milople_domain == "localhost" || 
            $milople_domain == "127.0.0.1" ||
            $milople_remoteAddr == "127.0.0.1" ||
            $milople_remoteAddr == "::1" ||
            (strlen($milople_domain) > 5 && substr($milople_domain, -5) === '.test') || 
            (strlen($milople_domain) > 6 && substr($milople_domain, -6) === '.local') || 
            (strlen($milople_domain) > 4 && substr($milople_domain, -4) === '.dev') || 
            strpos($milople_domain, 'xampp') !== false
            ) {
            return true;
        }
        if ($milople_temp == '') {
            $milople_temp = $this->scopeConfig->getValue('maintenance_page/license_status_group/serial_key', \Magento\Store\Model\ScopeInterface::SCOPE_STORE);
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
     */
    public function milople_getLicenseMessage()
    {
        return base64_decode('PGRpdj5MaWNlbnNlIG9mIDxiPk1pbG9wbGUgQ3VzdG9tIFByaWNlIE0yPC9iPiBleHRlbnNpb24gaGFzIGJlZW4gdmlvbGF0ZWQuIFRvIGdldCBzZXJpYWwga2V5IHBsZWFzZSBjb250YWN0IHVzIG9uIDxiPmh0dHBzOi8vd3d3Lm1pbG9wbGUuY29tL21hZ2VudG8tZXh0ZW5zaW9ucy9jb250YWN0cy88L2I=');
    }

    /**
     * Licensing Logic - License violation message for admin
     */
    public function milople_getLicenseAdminMessage()
    {
        return base64_decode('PGRpdj5MaWNlbnNlIG9mIDxiPk1pbG9wbGUgQ3VzdG9tIFByaWNlIE0yPC9iPiBleHRlbnNpb24gaGFzIGJlZW4gdmlvbGF0ZWQuIFRvIGdldCBzZXJpYWwga2V5IHBsZWFzZSBjb250YWN0IHVzIG9uIDxiPmh0dHBzOi8vd3d3Lm1pbG9wbGUuY29tL21hZ2VudG8tZXh0ZW5zaW9ucy9jb250YWN0cy88L2I=');
    }

    /**
     * @return string
     */
    public function milople_getWhitelistedIps()
    {
        return $this->scopeConfig->getValue('maintenance_page/general/whitelist_ips', ScopeInterface::SCOPE_STORE);
    }

    /**
     * Get allowed URLs
     *
     * @return string
     */
    public function milople_getAllowedUrls()
    {
        return $this->scopeConfig->getValue('maintenance_page/general/allowed_urls', ScopeInterface::SCOPE_STORE);
    }

    /**
     * @return string
     */
    public function milople_getRedirectType()
    {
        return $this->scopeConfig->getValue(
            'maintenance_page/general/redirect_to',
            ScopeInterface::SCOPE_STORE
        ) ?: 'maintenance';
    }

    /**
     * @return string
     */
    public function milople_getProgressSteps()
    {
        return $this->scopeConfig->getValue(
            'maintenance_page/general/progress_steps',
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * @return string
     */
    public function milople_getMaintenanceType()
    {
        return $this->scopeConfig->getValue(
            'maintenance_page/general/maintenance_type',
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * Get page template mode
     *
     * @return string
     */
    public function milople_getPageTemplateMode()
    {
        return $this->scopeConfig->getValue(
            'maintenance_page/design/page_template',
            ScopeInterface::SCOPE_STORE
        ) ?: 'default';
    }

    /**
     * Check if custom template is enabled
     *
     * @return bool
     */
    public function milople_isCustomTemplateEnabled()
    {
        return $this->milople_getPageTemplateMode() === 'custom';
    }

    /**
     * Get selected template
     *
     * @return string
     */
    public function milople_getSelectedTemplate()
    {
        if (!$this->milople_isCustomTemplateEnabled()) {
            return 'default';
        }
        return $this->scopeConfig->getValue(
            'maintenance_page/design/template',
            ScopeInterface::SCOPE_STORE
        ) ?: 'default';
    }

    /**
     * Get selected layout
     *
     * @return string
     */
    public function milople_getSelectedLayout()
    {
        return $this->scopeConfig->getValue(
            'maintenance_page/page_layout/select_layout',
            ScopeInterface::SCOPE_STORE
        ) ?: '1column';
    }

    /**
     * Get logo URL
     *
     * @return string|bool
     */
    public function milople_getLogoUrl()
    {
        $milople_logo = $this->scopeConfig->getValue('maintenance_page/design/logo', ScopeInterface::SCOPE_STORE);
        if ($milople_logo) {
            return $this->milople_urlBuilder->getBaseUrl(['_type' => UrlInterface::URL_TYPE_MEDIA])
                . 'maintenance/logo/' . $milople_logo;
        }
        return false;
    }

    /**
     * Get title
     *
     * @return \Magento\Framework\Phrase
     */
    public function milople_getTitle()
    {
        if (!$this->milople_isCustomTemplateEnabled()) {
            return __('Coming Soon');
        }
        return $this->scopeConfig->getValue(
            'maintenance_page/design/title',
            ScopeInterface::SCOPE_STORE
        ) ?: __('Coming Soon');
    }

    /**
     * Get message
     *
     * @return \Magento\Framework\Phrase
     */
    public function milople_getMessage()
    {
        if (!$this->milople_isCustomTemplateEnabled()) {
            return __('Our website is currently under maintenance. We will be back shortly.');
        }
        return $this->scopeConfig->getValue(
            'maintenance_page/design/message',
            ScopeInterface::SCOPE_STORE
        ) ?: __('Our website is currently under maintenance. We will be back shortly.');
    }

    /**
     * Get background color
     *
     * @return string
     */
    public function milople_getBgColor()
    {
        if (!$this->milople_isCustomTemplateEnabled()) {
            return '#ffffff';
        }
        $milople_bgColor = $this->scopeConfig->getValue('maintenance_page/design/bg_color', ScopeInterface::SCOPE_STORE);
        if ($milople_bgColor) {
            return $milople_bgColor;
        }

        $milople_template = $this->milople_getSelectedTemplate();
        switch ($milople_template) {
            case 'premium':
                return '#f5f5f5';
            case 'playful':
                return '#fff1f2';
            case 'minimal':
            default:
                return '#ffffff';
        }
    }

    /**
     * Get font color
     *
     * @return string
     */
    public function milople_getFontColor()
    {
        if (!$this->milople_isCustomTemplateEnabled()) {
            return '#1e293b';
        }
        $milople_fontColor = $this->scopeConfig->getValue('maintenance_page/design/font_color', ScopeInterface::SCOPE_STORE);
        if ($milople_fontColor) {
            return $milople_fontColor;
        }

        $milople_template = $this->milople_getSelectedTemplate();
        switch ($milople_template) {
            case 'premium':
                return '#ffffff';
            case 'playful':
            case 'minimal':
            default:
                return '#1e293b';
        }
    }

    /**
     * Get background type
     *
     * @return string
     */
    public function milople_getBackgroundType()
    {
        return $this->scopeConfig->getValue(
            'maintenance_page/background/show_background_as',
            ScopeInterface::SCOPE_STORE
        ) ?: 'color';
    }

    /**
     * Get background image URL
     *
     * @return string|bool
     */
    public function milople_getBackgroundImageUrl()
    {
        $milople_image = $this->scopeConfig->getValue('maintenance_page/background/upload_image', ScopeInterface::SCOPE_STORE);
        if ($milople_image) {
            return $this->milople_urlBuilder->getBaseUrl(['_type' => UrlInterface::URL_TYPE_MEDIA])
                . 'maintenance/background/' . $milople_image;
        }
        return false;
    }

    /**
     * Get background video URL
     *
     * @return string
     */
    public function milople_getBackgroundVideoUrl()
    {
        return $this->scopeConfig->getValue('maintenance_page/background/upload_video', ScopeInterface::SCOPE_STORE);
    }

    /**
     * Get uploaded background video file URL (MP4, WebM, etc.)
     *
     * @return string|bool
     */
    public function milople_getBackgroundVideoFileUrl()
    {
        $milople_file = $this->scopeConfig->getValue(
            'maintenance_page/background/upload_video_file',
            ScopeInterface::SCOPE_STORE
        );
        if ($milople_file) {
            return $this->milople_urlBuilder->getBaseUrl(['_type' => UrlInterface::URL_TYPE_MEDIA])
                . 'maintenance/video/' . $milople_file;
        }
        return false;
    }

    /**
     * Check if YouTube video
     *
     * @param string $url
     * @return bool
     */
    public function milople_isYouTubeVideo($milople_url)
    {
        return strpos($milople_url, 'youtube.com') !== false || strpos($milople_url, 'youtu.be') !== false;
    }

    /**
     * Get YouTube video ID
     *
     * @param string $url
     * @return string|null
     */
    public function milople_getYouTubeVideoId($milople_url)
    {
        preg_match(
            '%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i',
            $milople_url,
            $milople_match
        );
        return isset($milople_match[1]) ? $milople_match[1] : null;
    }

    /**
     * Show background overlay
     *
     * @return bool
     */
    public function milople_showBackgroundOverlay()
    {
        return $this->scopeConfig->getValue(
            'maintenance_page/background/show_background_overlay',
            ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * Get end date
     *
     * @return string
     */
    public function milople_getEndDate()
    {
        return $this->scopeConfig->getValue('maintenance_page/general/end_date', ScopeInterface::SCOPE_STORE);
    }

    /**
     * Get end date timestamp
     *
     * @return int
     */
    public function milople_getEndDateTimestamp()
    {
        $milople_endDate = $this->milople_getEndDate();
        return $milople_endDate ? strtotime($milople_endDate) : 0;
    }

    /**
     * Get current time
     *
     * @return int
     */
    public function milople_getCurrentTime()
    {
        return $this->milople_date->timestamp();
    }

    /**
     * Show timer
     *
     * @return bool
     */
    public function milople_showTimer()
    {
        return $this->scopeConfig->getValue('maintenance_page/countdown/show_timer', ScopeInterface::SCOPE_STORE);
    }

    /**
     * Get timer title
     *
     * @return string
     */
    public function milople_getTimerTitle()
    {
        return $this->scopeConfig->getValue('maintenance_page/countdown/title', ScopeInterface::SCOPE_STORE);
    }

    /**
     * Get timer title color
     *
     * @return string
     */
    public function milople_getTimerTitleColor()
    {
        $milople_color = $this->scopeConfig->getValue(
            'maintenance_page/countdown/title_color',
            ScopeInterface::SCOPE_STORE
        );
        if ($milople_color) {
            return $milople_color;
        }
        return ($this->milople_getSelectedTemplate() === 'premium') ? '#ffffff' : '#1e293b';
    }

    /**
     * Get timer ends
     *
     * @return string
     */
    public function milople_getTimerEnds()
    {
        return $this->milople_getEndDate();
    }

    /**
     * Get timer ends timestamp
     *
     * @return int
     */
    public function milople_getTimerEndsTimestamp()
    {
        $milople_timerEnds = $this->milople_getTimerEnds();
        return $milople_timerEnds ? strtotime($milople_timerEnds) : 0;
    }

    /**
     * Show newsletter
     *
     * @return bool
     */
    public function milople_showNewsletter()
    {
        return $this->scopeConfig->getValue('maintenance_page/newsletter/show_newsletter', ScopeInterface::SCOPE_STORE);
    }

    /**
     * Get newsletter title
     *
     * @return \Magento\Framework\Phrase
     */
    public function milople_getNewsletterTitle()
    {
        return $this->scopeConfig->getValue(
            'maintenance_page/newsletter/newsletter_title',
            ScopeInterface::SCOPE_STORE
        ) ?: __('Get notified when we launch!');
    }

    /**
     * Get newsletter title color
     *
     * @return string
     */
    public function milople_getNewsletterTitleColor()
    {
        $milople_color = $this->scopeConfig->getValue(
            'maintenance_page/newsletter/newsletter_title_color',
            ScopeInterface::SCOPE_STORE
        );
        if ($milople_color) {
            return $milople_color;
        }
        return ($this->milople_getSelectedTemplate() === 'premium') ? '#ffffff' : '#1e293b';
    }

    /**
     * Show social links
     *
     * @return bool
     */
    public function milople_showSocial()
    {
        return $this->scopeConfig->getValue('maintenance_page/social/show_social', ScopeInterface::SCOPE_STORE);
    }

    /**
     * Get social title
     *
     * @return \Magento\Framework\Phrase
     */
    public function milople_getSocialTitle()
    {
        return $this->scopeConfig->getValue(
            'maintenance_page/social/social_title',
            ScopeInterface::SCOPE_STORE
        ) ?: __('Connect With Us');
    }

    /**
     * Get social title color
     *
     * @return string
     */
    public function milople_getSocialTitleColor()
    {
        $milople_color = $this->scopeConfig->getValue(
            'maintenance_page/social/social_title_color',
            ScopeInterface::SCOPE_STORE
        );
        if ($milople_color) {
            return $milople_color;
        }
        return ($this->milople_getSelectedTemplate() === 'premium') ? '#ffffff' : '#1e293b';
    }

    /**
     * Get social links
     *
     * @return array
     */
    public function milople_getSocialLinks()
    {
        if (!$this->milople_showSocial()) {
            return [];
        }
        $milople_platforms = ['facebook', 'google', 'linkedin', 'twitter', 'youtube', 'instagram', 'pinterest'];
        $milople_links = [];
        foreach ($milople_platforms as $milople_platform) {
            $milople_url = $this->scopeConfig->getValue("maintenance_page/social/$milople_platform", ScopeInterface::SCOPE_STORE);
            if ($milople_url) {
                $milople_links[$milople_platform] = [
                    'url' => $milople_url
                ];
            }
        }
        return $milople_links;
    }

    /**
     * Get footer text
     *
     * @return string
     */
    public function milople_getFooterText()
    {
        return $this->scopeConfig->getValue('maintenance_page/social/footer_text', ScopeInterface::SCOPE_STORE);
    }

    /**
     * Get custom CSS
     *
     * @return string
     */
    public function milople_getCustomCss()
    {
        return $this->scopeConfig->getValue('maintenance_page/advanced/custom_css', ScopeInterface::SCOPE_STORE);
    }
    
    /**
     * Helper to get system config values
     */
    public function milople_getConfig($milople_config_path)
    {
        return $this->scopeConfig->getValue(
            $milople_config_path,
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * Robust IP check logic ported from Security extension
     * Supports exact match, wildcards (*) and ranges (-)
     * 
     * @param string $ip The candidate IP to check
     * @param string $range The whitelisted IP, pattern or range
     * @return bool
     */
    public function milople_checkIp($ip, $range)
    {
        if ($ip === '::1') {
            $ip = '127.0.0.1';
        }
        $ip = preg_replace('/^::ffff:/i', '', $ip);

        if (strpos($range, '*') !== false) {
            $low = $high = $range;
            if (strpos($range, '-') !== false) {
                list($low, $high) = explode('-', $range, 2);
            }
            $low   = str_replace('*', '0', $low);
            $high  = str_replace('*', '255', $high);
            $range = $low . '-' . $high;
        }

        if (strpos($range, '-') !== false) {
            list($low, $high) = explode('-', $range, 2);

            return $this->milople_ipCompare($ip, $low, 1) && $this->milople_ipCompare($ip, $high, -1);
        }

        return $this->milople_ipCompare($ip, $range);
    }

    /**
     * @param string $ip1
     * @param string $ip2
     * @param int    $op  0 = exact match, 1 = ip1 >= ip2, -1 = ip1 <= ip2
     * @return bool
     */
    private function milople_ipCompare($ip1, $ip2, $op = 0)
    {
        $ip1Arr = explode('.', $ip1);
        $ip2Arr = explode('.', $ip2);

        for ($i = 0; $i < 4; $i++) {
            if ((int)$ip1Arr[$i] < (int)$ip2Arr[$i]) {
                return ($op === -1);
            }
            if ((int)$ip1Arr[$i] > (int)$ip2Arr[$i]) {
                return ($op === 1);
            }
        }
        
        return true;
    }
}
