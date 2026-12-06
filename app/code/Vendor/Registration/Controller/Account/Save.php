<?php
namespace Vendor\Registration\Controller\Account;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Vendor\Registration\Model\RegistrationFactory;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\MediaStorage\Model\File\UploaderFactory;
use Magento\Framework\Filesystem;
use Magento\Framework\Encryption\EncryptorInterface;

class Save extends Action
{
    protected $registrationFactory;
    protected $uploaderFactory;
    protected $filesystem;
    protected $encryptor;

    public function __construct(
        Context $context,
        RegistrationFactory $registrationFactory,
        UploaderFactory $uploaderFactory,
        Filesystem $filesystem,
        EncryptorInterface $encryptor
    ) {
        parent::__construct($context);
        $this->registrationFactory = $registrationFactory;
        $this->uploaderFactory = $uploaderFactory;
        $this->filesystem = $filesystem;
        $this->encryptor = $encryptor;
    }

    public function execute()
    {
        $data = $this->getRequest()->getPostValue();
        if ($data) {
            try {
                $model = $this->registrationFactory->create();
                
                try {
                    $uploader = $this->uploaderFactory->create(['fileId' => 'profile_image']);
                    $uploader->setAllowedExtensions(['jpg', 'jpeg', 'gif', 'png']);
                    $uploader->setAllowRenameFiles(true);
                    $uploader->setFilesDispersion(true);
                    $path = $this->filesystem->getDirectoryRead(DirectoryList::MEDIA)->getAbsolutePath('vendor/registration/');
                    $result = $uploader->save($path);
                    $data['profile_image'] = 'vendor/registration' . $result['file'];
                } catch (\Exception $e) {
                }

                if (isset($data['hobbies']) && is_array($data['hobbies'])) {
                    $data['hobbies'] = implode(',', $data['hobbies']);
                }

                if (isset($data['password'])) {
                    $data['password'] = $this->encryptor->getHash($data['password'], true);
                }

                unset($data['confirm_password']);
                unset($data['terms']);
                unset($data['form_key']);

                $model->setData($data);
                $model->save();

                $this->messageManager->addSuccessMessage(__('Registration data has been saved.'));
                return $this->_redirect('registration/account/index');
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage($e->getMessage());
                return $this->_redirect('*/*/create');
            }
        }
        return $this->_redirect('*/*/create');
    }
}
