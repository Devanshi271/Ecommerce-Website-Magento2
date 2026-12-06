<?php
namespace Vendor\Registration\Block;

use Magento\Framework\View\Element\Template;
use Vendor\Registration\Model\ResourceModel\Registration\CollectionFactory;
use Magento\Store\Model\StoreManagerInterface;

class RegistrationList extends Template{
    protected $collectionFactory;
    protected $storeManager;

    public function __construct(
        Template\Context $context,
        CollectionFactory $collectionFactory,
        StoreManagerInterface $storeManager,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->collectionFactory = $collectionFactory;
        $this->storeManager = $storeManager;
    }

    public function getRegistrationData(){
        $collection = $this->collectionFactory->create();
        $collection->setOrder('created_at', 'DESC');
        return $collection;
    }

    public function getImageUrl($path){
        return $this->storeManager->getStore()->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA) . $path;
    }
}
