<?php

namespace Custommodule\Adminemp\Controller\Adminhtml\Index;

use Magento\Backend\App\Action;
use Magento\Framework\View\Result\PageFactory;

class Edit extends Action
{
    protected $resultPageFactory;

    public function __construct(
        Action\Context $context,
        PageFactory $resultPageFactory
    ) {
        parent::__construct($context);
        $this->resultPageFactory = $resultPageFactory;
    }

    // public function execute()
    // {
    //      $resultPage = $this->resultPageFactory->create();

    //     // ✅ Title set
    //     $resultPage->getConfig()->getTitle()->prepend(__('Edit Employee'));

    //     return $resultPage;
    //     // return $this->resultPageFactory->create();
    // }
    public function execute()
    {
        $id = $this->getRequest()->getParam('entity_id');
        // echo $id;
        // die;

        $resultPage = $this->resultPageFactory->create();

        if ($id) {
            // Load your model (replace with your actual model class)
            $employee = $this->_objectManager->create(\Custommodule\Adminemp\Model\Employee::class)->load($id);

            if ($employee->getId()) {
                $name = $employee->getName(); // change field if needed

                $resultPage->getConfig()->getTitle()->prepend(__('%1', $name));
            } else {
                $resultPage->getConfig()->getTitle()->prepend(__('Employee Not Found'));
            }
        } else {
            $resultPage->getConfig()->getTitle()->prepend(__('New Employee'));
        }

        return $resultPage;
    }
}
