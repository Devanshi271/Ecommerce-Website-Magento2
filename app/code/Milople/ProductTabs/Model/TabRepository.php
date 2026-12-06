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

namespace Milople\ProductTabs\Model;

use Milople\ProductTabs\Api\TabRepositoryInterface;
use Milople\ProductTabs\Api\Data\TabInterface;
use Milople\ProductTabs\Api\Data\TabSearchResultsInterfaceFactory;
use Milople\ProductTabs\Model\ResourceModel\Tab as ResourceTab;
use Milople\ProductTabs\Model\ResourceModel\Tab\CollectionFactory as TabCollectionFactory;
use Milople\ProductTabs\Model\TabFactory;
use Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;

class TabRepository implements TabRepositoryInterface
{
    protected $milople_resource;
    protected $milople_tabFactory;
    protected $milople_tabCollectionFactory;
    protected $milople_searchResultsFactory;
    protected $milople_collectionProcessor;

    /**
     * @param ResourceTab $milople_resource
     * @param TabFactory $milople_tabFactory
     * @param TabCollectionFactory $milople_tabCollectionFactory
     * @param TabSearchResultsInterfaceFactory $milople_searchResultsFactory
     * @param CollectionProcessorInterface $milople_collectionProcessor
     */
    public function __construct(
        ResourceTab $milople_resource,
        TabFactory $milople_tabFactory,
        TabCollectionFactory $milople_tabCollectionFactory,
        TabSearchResultsInterfaceFactory $milople_searchResultsFactory,
        CollectionProcessorInterface $milople_collectionProcessor
    ) {
        $this->milople_resource = $milople_resource;
        $this->milople_tabFactory = $milople_tabFactory;
        $this->milople_tabCollectionFactory = $milople_tabCollectionFactory;
        $this->milople_searchResultsFactory = $milople_searchResultsFactory;
        $this->milople_collectionProcessor = $milople_collectionProcessor;
    }

    public function milople_save(TabInterface $milople_tab)
    {
        try {
            $this->milople_resource->save($milople_tab);
        } catch (\Exception $milople_exception) {
            throw new CouldNotSaveException(__($milople_exception->getMessage()));
        }
        return $milople_tab;
    }

    public function milople_getById($milople_tabId)
    {
        $milople_tab = $this->milople_tabFactory->create();
        $this->milople_resource->load($milople_tab, $milople_tabId);
        if (!$milople_tab->getId()) {
            throw new NoSuchEntityException(__('Tab with ID "%1" does not exist.', $milople_tabId));
        }
        return $milople_tab;
    }

    public function milople_getList(\Magento\Framework\Api\SearchCriteriaInterface $milople_searchCriteria)
    {
        $milople_collection = $this->milople_tabCollectionFactory->create();
        $this->milople_collectionProcessor->process($milople_searchCriteria, $milople_collection);
        $milople_searchResults = $this->milople_searchResultsFactory->create();
        $milople_searchResults->setSearchCriteria($milople_searchCriteria);
        $milople_searchResults->setItems($milople_collection->getItems());
        $milople_searchResults->setTotalCount($milople_collection->getSize());
        return $milople_searchResults;
    }

    public function milople_delete(TabInterface $milople_tab)
    {
        try {
            $this->milople_resource->delete($milople_tab);
        } catch (\Exception $milople_exception) {
            throw new CouldNotDeleteException(__($milople_exception->getMessage()));
        }
        return true;
    }

    public function milople_deleteById($milople_tabId)
    {
        return $this->milople_delete($this->milople_getById($milople_tabId));
    }
}
