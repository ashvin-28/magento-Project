<?php

namespace Custommodule\Mymodule\Block;

use Custommodule\Mymodule\Model\EmployeeFactory;

class Edit extends \Magento\Framework\View\Element\Template
{
	protected $_pageFactory;
	protected $_coreRegistry;
	protected $_employeeFactory;
	public function __construct(
		\Magento\Framework\View\Element\Template\Context $context,
		\Magento\Framework\View\Result\PageFactory $pageFactory,
		\Magento\Framework\Registry $coreRegistry,
		EmployeeFactory $employeeFactory,
		array $data = []
	) {
		$this->_pageFactory = $pageFactory;
		$this->_coreRegistry = $coreRegistry;
		$this->_employeeFactory = $employeeFactory;
		return parent::__construct($context, $data);
	}

	public function execute()
	{
		// echo 465454;
		// die;
		return $this->_pageFactory->create();
	}

	public function getEditData()
	{

		$id = $this->_coreRegistry->registry('edit_id');

		$postData = $this->_employeeFactory->create()->load($id);
		// $result = $postData->load($id);
		// $result = $result->getData();
		// echo "<pre>";
		// print_r($result);
		// die;
		return $postData;
		
	}
}
