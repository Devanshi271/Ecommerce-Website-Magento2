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

namespace Milople\ProductTabs\Ui\Component\Listing\Column;

use Magento\Framework\View\Element\UiComponent\ContextInterface;
use Magento\Framework\View\Element\UiComponentFactory;
use Magento\Ui\Component\Listing\Columns\Column;
use Magento\Framework\UrlInterface;

class TabActions extends Column
{
    const URL_PATH_EDIT = 'producttabs/tab/edit';
    const URL_PATH_DELETE = 'producttabs/tab/delete';

    protected $milople_urlBuilder;

    /**
     * @param ContextInterface $milople_context
     * @param UiComponentFactory $milople_uiComponentFactory
     * @param UrlInterface $milople_urlBuilder
     * @param array $milople_components
     * @param array $milople_data
     */
    public function __construct(
        ContextInterface $milople_context,
        UiComponentFactory $milople_uiComponentFactory,
        UrlInterface $milople_urlBuilder,
        array $components = [],
        array $data = []
    ) {
        $this->milople_urlBuilder = $milople_urlBuilder;
        parent::__construct($milople_context, $milople_uiComponentFactory, $components, $data);
    }

    public function prepareDataSource(array $milople_dataSource)
    {
        if (isset($milople_dataSource['data']['items'])) {
            foreach ($milople_dataSource['data']['items'] as &$milople_item) {
                if (isset($milople_item['tab_id'])) {
                    $milople_item[$this->getData('name')] = [
                        'edit' => [
                            'href' => $this->milople_urlBuilder->getUrl(
                                static::URL_PATH_EDIT,
                                ['tab_id' => $milople_item['tab_id']]
                            ),
                            'label' => __('Edit')
                        ],
                        'delete' => [
                            'href' => $this->milople_urlBuilder->getUrl(
                                static::URL_PATH_DELETE,
                                ['tab_id' => $milople_item['tab_id']]
                            ),
                            'label' => __('Delete'),
                            'confirm' => [
                                'title' => __('Delete %1', $milople_item['title']),
                                'message' => __('Are you sure you want to delete a %1 record?', $milople_item['title'])
                            ]
                        ]
                    ];
                }
            }
        }
        return $milople_dataSource;
    }
}