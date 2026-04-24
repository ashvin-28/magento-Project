<?php

namespace Custommodule\Mymodule\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

class DemoObserver implements ObserverInterface
{
    public function execute(Observer $observer)
    {
        // 🔥 Data receive karo
        $message = $observer->getEvent()->getMessage();

        echo "Observer Called: " . $message . "<br>";
        // echo 123 . "<br>";
    }
}
