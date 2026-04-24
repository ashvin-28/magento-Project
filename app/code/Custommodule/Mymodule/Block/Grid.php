<?php

namespace Custommodule\Mymodule\Block;

use Magento\Framework\View\Element\Template;
use Custommodule\Mymodule\Model\ResourceModel\Employee\CollectionFactory;

class Grid extends Template
{

protected $collectionFactory;

public function __construct(
Template\Context $context,
CollectionFactory $collectionFactory,
array $data=[]
){
parent::__construct($context,$data);
$this->collectionFactory = $collectionFactory;
}

public function getEmployees()
{
return $this->collectionFactory->create();
}

}