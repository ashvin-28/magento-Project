<?php

namespace Custommodule\Mymodule\Model;

use Magento\Framework\Event\ManagerInterface;

class Test
{
    protected $eventManager;

    public function __construct(ManagerInterface $eventManager)
    {
        $this->eventManager = $eventManager;
    }

    public function execute()
    {
        // echo "Before Event<br>";

        $this->eventManager->dispatch(
            'custom_demo_event',
            ['message' => 'Hello Magento']
        );

        // echo "After Event<br>";
    }
}
