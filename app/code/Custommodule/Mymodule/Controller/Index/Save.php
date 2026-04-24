<?php

namespace Custommodule\Mymodule\Controller\Index;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Custommodule\Mymodule\Model\EmployeeFactory;
use Custommodule\Mymodule\Model\ResourceModel\Employee;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\MediaStorage\Model\File\UploaderFactory;
use Magento\Framework\Filesystem;
class Save extends Action
{

    protected $employeeFactory;
    protected $employeeResource;
    protected $uploaderFactory;
    protected $filesystem;

    public function __construct(
        Context $context,
        EmployeeFactory $employeeFactory,
        Employee $employeeResource,
        UploaderFactory $uploaderFactory,
        Filesystem $filesystem
    ) {
        parent::__construct($context);

        $this->employeeFactory = $employeeFactory;
        $this->employeeResource = $employeeResource;
        $this->uploaderFactory = $uploaderFactory;
        $this->filesystem = $filesystem;
    }

    public function execute()
    {


        $data = $this->getRequest()->getPostValue();
        // echo "<pre>"; print_r($data);die;
        $model = $this->employeeFactory->create();
        // echo "<pre>"; print_r($model);die;

        /* convert hobbies */
        $hobbies = '';
        if (isset($data['hobbies'])) {
            $hobbies = implode(',', $data['hobbies']);
        }

        // /* load for update */
        // if (isset($data['emp_id']) && $data['emp_id'] != '') {
        //     $model->load($data['emp_id']);
        // }

        /* image upload */

        // $imageName = $model->getimage_field_name();
        if (isset($_FILES['image']['name']) && $_FILES['image']['name'] != '') {

            $uploader = $this->uploaderFactory->create(['fileId' => 'image']);

            $uploader->setAllowedExtensions(['jpg', 'jpeg', 'png', 'gif']);
            $uploader->setAllowRenameFiles(true);
            $uploader->setFilesDispersion(false);
            // echo "<pre>"; print_r($this->filesystem->getDirectoryRead(DirectoryList::MEDIA));die;
            $mediaPath = $this->filesystem
                ->getDirectoryRead(DirectoryList::MEDIA)
                ->getAbsolutePath('images/');

            $result = $uploader->save($mediaPath);

            $imageName = $result['file'];
            // echo $imageName;die;

        }

        $model->setData('emp_fname', $data['fname']);
        $model->setData('emp_lname', $data['lname']);
        $model->setData('gender', $data['gender']);
        $model->setData('hobbies', $hobbies);
        $model->setData('image_field_name', $imageName);

        $this->employeeResource->save($model);

        $this->messageManager->addSuccessMessage(__('Employee Saved'));

        return $this->_redirect('mymodule/index/grid');
    }
}