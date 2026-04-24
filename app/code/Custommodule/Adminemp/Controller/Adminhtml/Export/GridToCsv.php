<?php

namespace Custommodule\Adminemp\Controller\Adminhtml\Export;

use Magento\Backend\App\Action;
use Magento\Framework\App\Response\Http\FileFactory;
use Custommodule\Adminemp\Model\ResourceModel\Employee\CollectionFactory;

class GridToCsv extends Action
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
        $fileName = 'employee.csv';
        $collection = $this->collectionFactory->create();

        $content = '';

        // HEADER
        $content .= "ID,Name,Address,Married,DOB,Gender,Department,Skills\n";

        foreach ($collection as $item) {
            $content .=
                $item->getEntityId() . "," .
                '"' . $item->getName() . '",' .
                '"' . $item->getDescription() . '",' .
                $item->getMarriedstatus() . "," .
                $item->getDob() . "," .
                $item->getGender() . "," .
                $item->getDepartment() . "," .
                '"' . $item->getSkills() . '"' .
                "\n";
        }

        return $this->fileFactory->create(
            $fileName,
            $content,
            \Magento\Framework\App\Filesystem\DirectoryList::VAR_DIR
        );
    }
}
