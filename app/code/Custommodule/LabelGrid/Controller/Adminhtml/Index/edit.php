<?php

namespace Custommodule\LabelGrid\Controller\Adminhtml\Index;

use Magento\Backend\App\Action;
use Magento\Framework\View\Result\PageFactory;

class Edit extends Action
{
    protected $resultPageFactory;

    public function __construct(
        Action\Context $context,
        PageFactory $resultPageFactory
    ) {
        parent::__construct($context);
        $this->resultPageFactory = $resultPageFactory;
    }


    public function execute()
    {
        $id = $this->getRequest()->getParam('label_id');


        $resultPage = $this->resultPageFactory->create();

        if ($id) {
            $label = $this->_objectManager->create(\Custommodule\LabelGrid\Model\Label::class)->load($id);

            if ($label->getId()) {
                $name = $label->getName();

                $resultPage->getConfig()->getTitle()->prepend(__('%1', $name));
            } else {
                $resultPage->getConfig()->getTitle()->prepend(__('label Not Found'));
            }
        } else {
            $resultPage->getConfig()->getTitle()->prepend(__('New label'));
        }

        return $resultPage;
    }
}
