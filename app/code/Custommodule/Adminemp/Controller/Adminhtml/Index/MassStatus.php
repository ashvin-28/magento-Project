<?php
namespace Custommodule\Adminemp\Controller\Adminhtml\Index;

use Magento\Backend\App\Action;
use Magento\Ui\Component\MassAction\Filter;
use Custommodule\Adminemp\Model\ResourceModel\Employee\CollectionFactory;

class MassStatus extends Action
{
    protected $filter;
    protected $collectionFactory;

    public function __construct(
        Action\Context $context,
        Filter $filter,
        CollectionFactory $collectionFactory
    ) {
        parent::__construct($context);
        $this->filter = $filter;
        $this->collectionFactory = $collectionFactory;
    }

    public function execute()
    {
        $status = $this->getRequest()->getParam('status');

        $collection = $this->filter->getCollection(
            $this->collectionFactory->create()
        );

        $count = 0;

        foreach ($collection as $item) {
            $item->setMarriedstatus($status);
            $item->save();
            $count++;
        }

        $this->messageManager->addSuccessMessage(
            __('%1 record(s) updated.', $count)
        );

        return $this->_redirect('*/*/');
    }
}