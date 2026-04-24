<?php

namespace Custommodule\Mymodule\Controller\Index;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Custommodule\Mymodule\Model\EmployeeFactory;
use Custommodule\Mymodule\Model\ResourceModel\Employee;

class Inlineedit extends Action
{

protected $employeeFactory;
protected $employeeResource;

public function __construct(
Context $context,
EmployeeFactory $employeeFactory,
Employee $employeeResource
){
parent::__construct($context);
$this->employeeFactory = $employeeFactory;
$this->employeeResource = $employeeResource;
}

public function execute()
{

$id = $this->getRequest()->getParam('id');

$model = $this->employeeFactory->create()->load($id);

$model->setEmp_fname($this->getRequest()->getParam('fname'));
$model->setEmp_lname($this->getRequest()->getParam('lname'));
$model->setGender($this->getRequest()->getParam('gender'));
$model->setHobbies($this->getRequest()->getParam('hobbies'));

$this->employeeResource->save($model);

$this->messageManager->addSuccessMessage(__('Employee updated'));

}
}