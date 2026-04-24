<?php

namespace Custommodule\Adminemp\Controller\Adminhtml\Index;

use Magento\Backend\App\Action;
use Magento\Framework\View\Result\PageFactory;

class Add extends Action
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
        // echo 123;die;
        // return $this->resultPageFactory->create();
        // 👉 same form page open karte hain (Edit page)
        $resultPage = $this->resultPageFactory->create();

        // ✅ Title set
        $resultPage->getConfig()->getTitle()->prepend(__('New Employee'));

        return $resultPage;
    }
}
