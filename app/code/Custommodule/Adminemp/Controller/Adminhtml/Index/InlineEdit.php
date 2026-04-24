<?php

namespace Custommodule\Adminemp\Controller\Adminhtml\Index;

use Magento\Backend\App\Action;
use Magento\Framework\Controller\Result\JsonFactory;

class InlineEdit extends Action
{
    protected $jsonFactory;
    protected $employeeFactory;

    public function __construct(
        Action\Context $context,
        JsonFactory $jsonFactory,
        \Custommodule\Adminemp\Model\EmployeeFactory $employeeFactory
    ) {
        parent::__construct($context);
        $this->jsonFactory = $jsonFactory;
        $this->employeeFactory = $employeeFactory;
    }

    public function execute()
    {
        $resultJson = $this->jsonFactory->create();
        $error = false;
        $messages = [];

        $items = $this->getRequest()->getParam('items', []);

        if (!count($items)) {
            return $resultJson->setData([
                'messages' => ['No data to save'],
                'error' => true
            ]);
        }

        foreach ($items as $id => $data) {
            try {
                $model = $this->employeeFactory->create()->load($id);
                $model->addData($data);
                $model->save();
            } catch (\Exception $e) {
                $messages[] = "[ID: $id] " . $e->getMessage();
                $error = true;
            }
        }

        return $resultJson->setData([
            'messages' => $messages,
            'error' => $error
        ]);
    }
}
