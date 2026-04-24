<?php
namespace Custommodule\Mymodule\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Message\ManagerInterface;

class ProductAfterSaveObserver implements ObserverInterface
{
    protected $messageManager;

    public function __construct(ManagerInterface $messageManager)
    {
        $this->messageManager = $messageManager;
    }

    public function execute(Observer $observer)
    {
        // 🔥 Get product
        $product = $observer->getEvent()->getProduct();

        // 🔥 Get name
        $name = $product->getName();

        // 🔥 Modify name
        if (strpos($name, 'Observer') === false) {
            $product->setName($name ." Observer");
        }

        // ✅ Message show hoga
        $this->messageManager->addSuccessMessage(
            __('Product saved')
        );
    }
}