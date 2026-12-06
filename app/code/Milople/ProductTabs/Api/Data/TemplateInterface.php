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

namespace Milople\ProductTabs\Api\Data;

interface TemplateInterface
{
    const TEMPLATE_ID = 'template_id';
    const NAME = 'name';
    const DESCRIPTION = 'description';
    const CONTENT = 'content';
    const STATUS = 'status';
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';

    public function milople_getTemplateId();
    public function milople_setTemplateId($milople_templateId);
    public function milople_getName();
    public function milople_setName($milople_name);
    public function milople_getDescription();
    public function milople_setDescription($milople_description);
    public function milople_getContent();
    public function milople_setContent($milople_content);
    public function milople_getStatus();
    public function milople_setStatus($milople_status);
    public function milople_getCreatedAt();
    public function milople_setCreatedAt($milople_createdAt);
    public function milople_getUpdatedAt();
    public function milople_setUpdatedAt($milople_updatedAt);
}
