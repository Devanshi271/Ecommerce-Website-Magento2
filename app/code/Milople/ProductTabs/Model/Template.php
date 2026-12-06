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

use Magento\Framework\Model\AbstractModel;
use Milople\ProductTabs\Api\Data\TemplateInterface;

class Template extends AbstractModel implements TemplateInterface
{
    protected $_idFieldName = 'template_id';

    protected function _construct()
    {
        $this->_init(\Milople\ProductTabs\Model\ResourceModel\Template::class);
    }

    public function milople_getTemplateId()
    {
        return $this->getData(self::TEMPLATE_ID);
    }

    public function milople_setTemplateId($milople_templateId)
    {
        return $this->setData(self::TEMPLATE_ID, $milople_templateId);
    }

    public function milople_getName()
    {
        return $this->getData(self::NAME);
    }

    public function milople_setName($milople_name)
    {
        return $this->setData(self::NAME, $milople_name);
    }

    public function milople_getDescription()
    {
        return $this->getData(self::DESCRIPTION);
    }

    public function milople_setDescription($milople_description)
    {
        return $this->setData(self::DESCRIPTION, $milople_description);
    }

    public function milople_getContent()
    {
        return $this->getData(self::CONTENT);
    }

    public function milople_setContent($milople_content)
    {
        return $this->setData(self::CONTENT, $milople_content);
    }

    public function milople_getStatus()
    {
        return $this->getData(self::STATUS);
    }

    public function milople_setStatus($milople_status)
    {
        return $this->setData(self::STATUS, $milople_status);
    }

    public function milople_getCreatedAt()
    {
        return $this->getData(self::CREATED_AT);
    }

    public function milople_setCreatedAt($milople_createdAt)
    {
        return $this->setData(self::CREATED_AT, $milople_createdAt);
    }

    public function milople_getUpdatedAt()
    {
        return $this->getData(self::UPDATED_AT);
    }

    public function milople_setUpdatedAt($milople_updatedAt)
    {
        return $this->setData(self::UPDATED_AT, $milople_updatedAt);
    }

    /**
     * Save template
     *
     * @return $this
     */
    public function milople_save()
    {
        $this->getResource()->save($this);
        return $this;
    }

    /**
     * Delete template
     *
     * @return $this
     */
    public function milople_delete()
    {
        $this->getResource()->delete($this);
        return $this;
    }
}
