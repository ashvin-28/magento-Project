<?php

namespace Custommodule\Adminemp\Controller\Adminhtml\Index;

use Magento\Backend\App\Action;

class Delete extends Action
{
    protected $employeeFactory;

    public function __construct(
        Action\Context $context,
        \Custommodule\Adminemp\Model\EmployeeFactory $employeeFactory
    ) {
        parent::__construct($context);
        $this->employeeFactory = $employeeFactory;
    }

    public function execute()
    {
        $id = $this->getRequest()->getParam('entity_id');

        if ($id) {
            try {
                $model = $this->employeeFactory->create()->load($id);
                $model->delete();

                $this->messageManager->addSuccessMessage(__('Employee deleted successfully'));
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage(__('Error while deleting'));
            }
        }

        return $this->_redirect('*/*/');
    }
}