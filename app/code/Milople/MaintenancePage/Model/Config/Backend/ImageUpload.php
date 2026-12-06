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

namespace Milople\MaintenancePage\Model\Config\Backend;

use Magento\Config\Model\Config\Backend\Image;

/**
 * Image Upload Backend Model
 */
class ImageUpload extends Image
{
    /**
     * The tail part of directory path for uploading
     */
    public const UPLOAD_DIR = 'maintenance';

    /**
     * Makes substitution for template variables in directory path of file name
     *
     * @return bool
     */
    protected function _addWhetherScopeInfo()
    {
        return true;
    }

    /**
     * Getter for allowed extensions of uploaded files
     *
     * @return string[]
     */
    protected function _getAllowedExtensions()
    {
        return ['jpg', 'jpeg', 'gif', 'png', 'JPG', 'JPEG', 'GIF', 'PNG', 'webp', 'WEBP'];
    }
    
    /**
     * Return path to directory for upload file
     *
     * @return string
     */
    /**
     * Return path to directory for upload file
     *
     * @return string
     */
    protected function _getUploadDir()
    {
        $milople_fieldConfig = $this->getFieldConfig();
        $milople_path = $milople_fieldConfig['upload_dir']['value'] ?? $milople_fieldConfig['upload_dir'] ?? self::UPLOAD_DIR;
        return $this->_appendScopeInfo($milople_path);
    }

    /**
     * Get file data and normalize path for Windows compatibility
     *
     * @return array
     */
    protected function getFileData()
    {
        $milople_file = parent::getFileData();
        if (isset($milople_file['tmp_name'])) {
            $milople_file['tmp_name'] = str_replace('\\', '/', $milople_file['tmp_name']);
        }
        return $milople_file;
    }

    /**
     * Before save
     *
     * @return $this
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function beforeSave()
    {
        $milople_value = $this->getValue();
        $milople_file = $this->getFileData();

        if (!empty($milople_file)) {
            $milople_uploadDir = $this->_getUploadDir();
            try {
                /** @var \Magento\MediaStorage\Model\File\Uploader $uploader */
                $milople_uploader = $this->_uploaderFactory->create(['fileId' => $milople_file]);
                $milople_uploader->setAllowedExtensions($this->_getAllowedExtensions());
                $milople_uploader->setAllowRenameFiles(true);
                $milople_uploader->addValidateCallback('size', $this, 'validateMaxSize');

                $milople_destPath = $this->_mediaDirectory->getAbsolutePath($milople_uploadDir);
                $milople_destPath = str_replace('\\', '/', $milople_destPath);

                $milople_result = $milople_uploader->save($milople_destPath);
                if ($milople_result !== false) {
                    $milople_filename = $milople_result['file'];
                    if ($this->_addWhetherScopeInfo()) {
                        $milople_filename = $this->_prependScopeInfo($milople_filename);
                    }
                    $this->setValue($milople_filename);
                }
            } catch (\Exception $milople_e) {
                throw new \Magento\Framework\Exception\LocalizedException(__('%1', $milople_e->getMessage()));
            }
        } else {
            if (is_array($milople_value) && !empty($milople_value['delete'])) {
                $this->setValue('');
            } elseif (is_array($milople_value) && !empty($milople_value['value'])) {
                $this->setValue($milople_value['value']);
            } else {
                $this->unsValue();
            }
        }

        return $this;
    }
}



