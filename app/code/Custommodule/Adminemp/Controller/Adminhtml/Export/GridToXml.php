<?php

namespace Custommodule\Adminemp\Controller\Adminhtml\Export;

use Magento\Backend\App\Action;
use Magento\Framework\App\Response\Http\FileFactory;
use Custommodule\Adminemp\Model\ResourceModel\Employee\CollectionFactory;

class GridToXml extends Action
{
    protected $fileFactory;
    protected $collectionFactory;

    public function __construct(
        Action\Context $context,
        FileFactory $fileFactory,
        CollectionFactory $collectionFactory
    ) {
        parent::__construct($context);
        $this->fileFactory = $fileFactory;
        $this->collectionFactory = $collectionFactory;
    }

    public function execute()
    {
        $fileName = 'employee.xml';
        $collection = $this->collectionFactory->create();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<employees>';

        foreach ($collection as $item) {
            $xml .= '<employee>';
            $xml .= '<id>' . $item->getEntityId() . '</id>';
            $xml .= '<name>' . htmlspecialchars($item->getName()) . '</name>';
            $xml .= '<address>' . htmlspecialchars($item->getDescription()) . '</address>';
            $xml .= '<married>' . $item->getMarriedstatus() . '</married>';
            $xml .= '<dob>' . $item->getDob() . '</dob>';
            $xml .= '<gender>' . $item->getGender() . '</gender>';
            $xml .= '<department>' . $item->getDepartment() . '</department>';
            $xml .= '<skills>' . htmlspecialchars($item->getSkills()) . '</skills>';
            $xml .= '</employee>';
        }

        $xml .= '</employees>';

        return $this->fileFactory->create(
            $fileName,
            $xml,
            \Magento\Framework\App\Filesystem\DirectoryList::VAR_DIR
        );
    }
}
