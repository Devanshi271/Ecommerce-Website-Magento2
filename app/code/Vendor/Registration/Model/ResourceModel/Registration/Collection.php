<?php
namespace Vendor\Registration\Model\ResourceModel\Registration;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    protected $_idFieldName = 'id';

    protected function _construct()
    {
        $this->_init(
            \Vendor\Registration\Model\Registration::class,
            \Vendor\Registration\Model\ResourceModel\Registration::class
        );
    }
}
