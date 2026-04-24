<?php

namespace Custommodule\Mymodule\Observer;

use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Event\Observer;
use Magento\Framework\Message\ManagerInterface;

class CustomerLoginObserver implements ObserverInterface
{

protected $messageManager;

public function __construct(
    ManagerInterface $messageManager
){
    $this->messageManager = $messageManager;
}

public function execute(Observer $observer)
{
   // echo '<pre>';print_r($observer);die;
$customer = $observer->getEvent()->getCustomer();
// echo "<pre>";print_r($customer) ;die;
$name = $customer->getFirstname();

$this->messageManager->addSuccessMessage(
    __("%1 Logged In Successfully", $name)
);

}

}