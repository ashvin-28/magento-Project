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
            $xml .= '<id>' . $item->getId() . '</id>';
            $xml .= '<name>' . $item->getName() . '</name>';
            $xml .= '<email>' . $item->getEmail() . '</email>';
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
