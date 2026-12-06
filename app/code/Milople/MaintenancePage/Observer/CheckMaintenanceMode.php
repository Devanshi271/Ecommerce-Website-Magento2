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

namespace Milople\MaintenancePage\Observer;

use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Event\Observer;
use Magento\Framework\HTTP\PhpEnvironment\Request as HttpRequest;
use Psr\Log\LoggerInterface;

class CheckMaintenanceMode implements ObserverInterface
{
    /**
     * @var \Milople\MaintenancePage\Helper\Data
     */
    protected $milople_helper;

    /**
     * @var \Magento\Framework\App\ResponseInterface
     */
    protected $milople_response;

    /**
     * @var \Magento\Framework\UrlInterface
     */
    protected $milople_urlInterface;

    /**
     * @var \Magento\Framework\HTTP\PhpEnvironment\RemoteAddress
     */
    protected $milople_remoteAddress;

    /**
     * @var HttpRequest
     */
    protected $milople_httpRequest;

    /**
     * @var LoggerInterface
     */
    protected $milople_logger;

    /**
     * @param \Milople\MaintenancePage\Helper\Data $helper
     * @param \Magento\Framework\App\ResponseInterface $response
     * @param \Magento\Framework\UrlInterface $urlInterface
     * @param \Magento\Framework\HTTP\PhpEnvironment\RemoteAddress $remoteAddress
     * @param HttpRequest $httpRequest
     * @param LoggerInterface $logger
     */
    public function __construct(
        \Milople\MaintenancePage\Helper\Data $helper,
        \Magento\Framework\App\ResponseInterface $response,
        \Magento\Framework\UrlInterface $urlInterface,
        \Magento\Framework\HTTP\PhpEnvironment\RemoteAddress $remoteAddress,
        HttpRequest $httpRequest,
        LoggerInterface $logger
    ) {
        $this->milople_helper        = $helper;
        $this->milople_response      = $response;
        $this->milople_urlInterface  = $urlInterface;
        $this->milople_remoteAddress = $remoteAddress;
        $this->milople_httpRequest   = $httpRequest;
        $this->milople_logger        = $logger;
    }

    /**
     * @param Observer $observer
     * @return void
     */
    public function execute(Observer $observer)
    {
        $milople_enabled    = $this->milople_helper->milople_isMaintenanceEnabled();
        $milople_request    = $observer->getEvent()->getRequest();
        $milople_currentUrl = $this->milople_urlInterface->getCurrentUrl();

        $milople_isMaintenancePage = ($milople_request->getModuleName() == 'maintenance');
        $milople_isAdmin = (
            $milople_request->getModuleName() == 'adminhtml' ||
            strpos($milople_currentUrl, '/admin') !== false
        );

        if ($milople_isAdmin) {
            return;
        }

        $milople_isWhitelisted = $this->milople_isUserWhitelisted($observer);

        if ($milople_enabled && !$milople_isWhitelisted) {
            if ($milople_isMaintenancePage) {
                return;
            }
            $milople_redirectType = $this->milople_helper->milople_getRedirectType();

            if ($milople_redirectType == '404') {
                if ($milople_request->getModuleName() == 'cms' && $milople_request->getControllerName() == 'noroute') {
                    return;
                }
                $milople_request->setModuleName('cms')->setControllerName('noroute')->setActionName('index');
                $milople_request->setDispatched(false);
            } else {
                $milople_maintenanceUrl = $this->milople_urlInterface->getUrl('maintenance/index/index');
                $this->milople_response->setRedirect($milople_maintenanceUrl);
            }
        } elseif ($milople_isMaintenancePage) {
            $this->milople_response->setRedirect($this->milople_urlInterface->getBaseUrl());
        }
    }

    /**
     * @param Observer $observer
     * @return bool
     */
    protected function milople_isUserWhitelisted(Observer $observer)
    {
        $observer_request    = $observer->getEvent()->getRequest();
        $milople_requestPath = trim($observer_request->getPathInfo(), '/');
        $milople_currentUrl  = $this->milople_urlInterface->getCurrentUrl();

        $milople_whitelistedIps = $this->milople_helper->milople_getWhitelistedIps();

        if ($milople_whitelistedIps) {
            $milople_ips = preg_split('/[\r\n,; ]+/', (string)$milople_whitelistedIps, -1, PREG_SPLIT_NO_EMPTY);

            $xForwardedFor = $_SERVER['HTTP_X_FORWARDED_FOR'] 
            ?? $_SERVER['HTTP_X_REAL_IP'] 
            ?? null;

            $remoteAddr = $_SERVER['REMOTE_ADDR'] ?? '';
            $hostHeader = $_SERVER['HTTP_HOST'] ?? '';

            $isPrivateRemote = filter_var(
                $remoteAddr,
                FILTER_VALIDATE_IP,
                FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
            ) === false;

            if ($xForwardedFor) {
                $milople_candidates = array_values(array_filter(
                    array_map('trim', explode(',', $xForwardedFor))
                ));
            } elseif ($isPrivateRemote && filter_var($hostHeader, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE)) {
                $milople_candidates = [$hostHeader];
            } else {
                $milople_candidates = array_values(array_filter(
                    array_map('trim', explode(',', $this->milople_httpRequest->getClientIp()))
                ));
            }

            $isWhitelisted = false;
            foreach ($milople_ips as $whitelisted) {
                $whitelisted = trim($whitelisted);
                foreach ($milople_candidates as $candidate) {
                    if ($this->milople_helper->milople_checkIp($candidate, $whitelisted)) {
                        $isWhitelisted = true;
                        break 2;
                    }
                }
            }

            if ($isWhitelisted) {
                return true;
            }
        }

        $milople_allowedUrls = $this->milople_helper->milople_getAllowedUrls();

        if ($milople_allowedUrls) {
            $milople_urls = preg_split('/[\r\n, ]+/', (string)$milople_allowedUrls, -1, PREG_SPLIT_NO_EMPTY);

            $milople_originalUri = trim(parse_url($milople_currentUrl, PHP_URL_PATH) ?? '', '/');
            $milople_originalUri = strtolower(preg_replace('#^index\.php/?#i', '', $milople_originalUri));
            $milople_originalUri = trim($milople_originalUri, '/');

            foreach ($milople_urls as $milople_url) {
                $milople_url = trim($milople_url);
                if (empty($milople_url)) {
                    continue;
                }

                $milople_isWildcard = (strpos($milople_url, '#') !== false);
                $milople_urlToParse = $milople_url;

                if (strpos($milople_urlToParse, '://') !== false) {
                    $milople_urlToParse = parse_url($milople_urlToParse, PHP_URL_PATH) ?? '';
                }

                $milople_cleanConfigUrl = trim(str_replace('#', '', (string)$milople_urlToParse), '/');
                $milople_cleanConfigUrl = strtolower(preg_replace('#^index\.php/?#i', '', $milople_cleanConfigUrl));
                $milople_cleanConfigUrl = trim($milople_cleanConfigUrl, '/');

                $milople_checkPath = function ($path) use ($milople_cleanConfigUrl, $milople_isWildcard) {
                    if ($milople_cleanConfigUrl === 'home' && empty($path)) {
                        return true;
                    }
                    if ($milople_isWildcard) {
                        return ($path === $milople_cleanConfigUrl || strpos($path, $milople_cleanConfigUrl . '/') === 0);
                    }
                    return ($path === $milople_cleanConfigUrl);
                };

                if ($milople_checkPath(trim($milople_requestPath, '/')) || $milople_checkPath($milople_originalUri)) {
                    return true;
                }
            }
        }

        return false;
    }
}