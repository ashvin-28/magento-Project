<?php

namespace Custommodule\Mymodule\Controller\Index;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Custommodule\Mymodule\Model\EmployeeFactory;

class Delete extends Action
{

    protected $employeeFactory;

    public function __construct(
        Context $context,
        EmployeeFactory $employeeFactory
    ) {
        parent::__construct($context);
        $this->employeeFactory = $employeeFactory;
    }

    public function execute()
    {


        $id = $this->getRequest()->getParam('id');


        $model = $this->employeeFactory->create()->load($id);

        $model->delete();

        $this->messageManager->addSuccessMessage(__('Record Deleted'));

        return $this->_redirect('mymodule/index/grid');
    }
}
