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

namespace Milople\ProductTabs\Model\ResourceModel\Template\Grid;

use Magento\Framework\Data\Collection\Db\FetchStrategyInterface as FetchStrategy;
use Magento\Framework\Data\Collection\EntityFactoryInterface as EntityFactory;
use Magento\Framework\Event\ManagerInterface as EventManager;
use Psr\Log\LoggerInterface as Logger;
use Magento\Framework\View\Element\UiComponent\DataProvider\SearchResult;

class Collection extends SearchResult
{
    protected $_idFieldName = 'template_id';

    /**
     * @param EntityFactory $milople_entityFactory
     * @param Logger $milople_logger
     * @param FetchStrategy $milople_fetchStrategy
     * @param EventManager $milople_eventManager
     */
    public function __construct(
        EntityFactory $milople_entityFactory,
        Logger $milople_logger,
        FetchStrategy $milople_fetchStrategy,
        EventManager $milople_eventManager,
        $milople_mainTable = 'milople_producttabs_template',
        $milople_resourceModel = 'Milople\ProductTabs\Model\ResourceModel\Template',
        $milople_identifierName = 'template_id'
    ) {
        parent::__construct($milople_entityFactory, $milople_logger, $milople_fetchStrategy, $milople_eventManager, $milople_mainTable, $milople_resourceModel, $milople_identifierName);
    }
}
