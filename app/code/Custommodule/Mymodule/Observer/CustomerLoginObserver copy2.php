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
    ) {
        $this->messageManager = $messageManager;
    }

    public function execute(Observer $observer)
    {
        // echo '<pre>';print_r($observer);die;
        // $customer = $observer->getEvent()->getCustomer();
        // // echo "<pre>";print_r($customer) ;die;
        // $name = $customer->getFirstname();

        $message = $observer->getEvent()->getMessage();


        $writer = new \Zend_Log_Writer_Stream(BP . '/var/log/observer.log');
        $logger = new \Zend_Log();
        $logger->addWriter($writer);
        $logger->info('Event Works: ' . $message);
        $this->messageManager->addSuccessMessage(
            __("%1 Logged In Successfully", $message)
        );
    }
}
