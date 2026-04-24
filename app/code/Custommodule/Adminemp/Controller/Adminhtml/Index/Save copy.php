<?php
namespace Custommodule\Adminemp\Controller\Adminhtml\Index;

use Magento\Backend\App\Action;
use Magento\Framework\App\Filesystem\DirectoryList;

class Save extends Action
{
    protected $employeeFactory;
    protected $uploaderFactory;
    protected $filesystem;

    public function __construct(
        Action\Context $context,
        \Custommodule\Adminemp\Model\EmployeeFactory $employeeFactory,
        \Magento\MediaStorage\Model\File\UploaderFactory $uploaderFactory,
        \Magento\Framework\Filesystem $filesystem
    ) {
        parent::__construct($context);
        $this->employeeFactory = $employeeFactory;
        $this->uploaderFactory = $uploaderFactory;
        $this->filesystem = $filesystem;
    }

    public function execute()
    {
        $data = $this->getRequest()->getPostValue();
        // echo "<pre>"; print_r($data); die;
        if ($data) {

            if (isset($data['image'][0]['name'])) {

                $fileName = $data['image'][0]['name'];

                $mediaDirectory = $this->filesystem
                    ->getDirectoryWrite(DirectoryList::MEDIA);

                $target = $mediaDirectory->getAbsolutePath('employee/');

                $uploader = $this->uploaderFactory->create(['fileId' => 'image']);
                echo 123;die;
                $uploader->setAllowedExtensions(['jpg','jpeg','png']);
                $uploader->setAllowRenameFiles(true);
                $result = $uploader->save($target);

                

                $data['image'] = 'employee/' . $result['file'];
            } else {
                unset($data['image']);
            }

            if (isset($data['skills']) && is_array($data['skills'])) {
                $data['skills'] = implode(',', $data['skills']);
            }

            $model = $this->employeeFactory->create();

            if (!empty($data['entity_id'])) {
                $model->load($data['entity_id']);
            }

            $model->setData($data);
            $model->save();

            $this->messageManager->addSuccessMessage(__('Saved Successfully'));
        }

        return $this->_redirect('*/*/');
    }
}