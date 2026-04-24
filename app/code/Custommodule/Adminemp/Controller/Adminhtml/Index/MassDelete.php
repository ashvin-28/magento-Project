<?php
namespace Custommodule\Adminemp\Controller\Adminhtml\Index;

use Magento\Backend\App\Action;
use Magento\Ui\Component\MassAction\Filter;
use Custommodule\Adminemp\Model\ResourceModel\Employee\CollectionFactory;

class MassDelete extends Action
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
        $collection = $this->filter->getCollection(
            $this->collectionFactory->create()
        );

        $deletedCount = 0;

        foreach ($collection as $item) {
            $item->delete();
            $deletedCount++;
        }

        $this->messageManager->addSuccessMessage(
            __('%1 record(s) deleted.', $deletedCount)
        );

        return $this->_redirect('employee/index/index');
    }
}