<?php
namespace Vendor\Registration\Model;

use Magento\Framework\Model\AbstractModel;

class Registration extends AbstractModel
{
    protected function _construct()
    {
        $this->_init(\Vendor\Registration\Model\ResourceModel\Registration::class);
    }
}
