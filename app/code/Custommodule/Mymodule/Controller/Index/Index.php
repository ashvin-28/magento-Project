<?php

namespace Custommodule\Mymodule\Controller\Index;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;
use Custommodule\Mymodule\Model\Test;

class Index extends Action
{
 protected $test;
protected $resultPageFactory;

public function __construct(
Context $context,
PageFactory $resultPageFactory,
Test $test
){
parent::__construct($context);
$this->resultPageFactory=$resultPageFactory;
 $this->test = $test;
}

public function execute()
{
    $this->test->execute();
return $this->resultPageFactory->create();
}

}