<?php

namespace Custommodule\Mymodule\Controller\Index;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Custommodule\Mymodule\Model\EmployeeFactory;
use Custommodule\Mymodule\Model\ResourceModel\Employee;

	class MassDelete extends Action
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

				$ids = $this->getRequest()->getParam('ids');
				 // echo '<pre>'; print_r($ids);die;	
				if(!empty($ids)){

					foreach ($ids as $id){

						$model = $this->employeeFactory->create()->load($id);

						$this->employeeResource->delete($model);

				}

					$this->messageManager->addSuccessMessage(__('Selected Employees Deleted'));

				}else{

					$this->messageManager->addErrorMessage(__('Please select employees'));

				}

				return $this->_redirect('mymodule/index/grid');

			}

	}