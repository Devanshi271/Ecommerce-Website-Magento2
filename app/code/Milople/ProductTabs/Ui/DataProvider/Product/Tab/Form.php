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

namespace Milople\ProductTabs\Ui\DataProvider\Product\Tab;

use Milople\ProductTabs\Model\ResourceModel\Tab\CollectionFactory;
use Magento\Ui\DataProvider\AbstractDataProvider;
use Magento\Framework\App\RequestInterface;

class Form extends AbstractDataProvider
{
    protected $collection;
    protected $loadedData;
    protected $request;
    protected $primaryFieldName;
    protected $requestFieldName;

    protected $session;

    /**
     * @param CollectionFactory $collectionFactory
     * @param RequestInterface $request
     * @param \Magento\Backend\Model\Session $session
     * @param array $meta
     * @param array $data
     */
    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        CollectionFactory $collectionFactory,
        RequestInterface $request,
        \Magento\Backend\Model\Session $session,
        array $meta = [],
        array $data = []
    ) {
        $this->collection = $collectionFactory->create();
        $this->request = $request;
        $this->session = $session;
        $this->primaryFieldName = $primaryFieldName;
        $this->requestFieldName = $requestFieldName;
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
    }

    public function getData()
    {
        if (isset($this->loadedData)) {
            return $this->loadedData;
        }

        $this->loadedData = [];
        $id = $this->request->getParam($this->requestFieldName);

        if ($id) {
            $this->collection->addFieldToFilter($this->primaryFieldName, $id);
            $items = $this->collection->getItems();
            foreach ($items as $tab) {
                $data = $tab->getData();

                if (isset($data['store_ids']) && !is_array($data['store_ids'])) {
                    $data['store_ids'] = explode(',', $data['store_ids']);
                }
                if (isset($data['customer_group_ids']) && !is_array($data['customer_group_ids'])) {
                    $data['customer_group_ids'] = explode(',', $data['customer_group_ids']);
                }

                $this->loadedData[$tab->getId()] = $data;
                break;
            }
        }

        $sessionData = $this->session->getFormData(true);
        if (!empty($sessionData)) {
            $tabId = $sessionData['tab_id'] ?? null;
            if ($tabId) {
                if (isset($this->loadedData[$tabId])) {
                    $this->loadedData[$tabId] = array_merge($this->loadedData[$tabId], $sessionData);
                } else {
                    $this->loadedData[$tabId] = $sessionData;
                }
            }
        }

        return $this->loadedData;
    }
}