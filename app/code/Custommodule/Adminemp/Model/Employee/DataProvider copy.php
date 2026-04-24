<?php
namespace Custommodule\Adminemp\Model\Employee;

use Magento\Ui\DataProvider\AbstractDataProvider;

class DataProvider extends AbstractDataProvider
{
    protected $collection;

    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        \Custommodule\Adminemp\Model\ResourceModel\Employee\CollectionFactory $collectionFactory,
        array $meta = [],
        array $data = []
    ) {
        $this->collection = $collectionFactory->create();
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
    }

    public function getData()
    {
        $data= [
            'totalRecords' => $this->collection->getSize(),
            'items' => $this->collection->getData()
        ];
        return $data;
    //    echo "<pre>";print_r($data);die;

    }
//     public function getData()
// {
//     echo "<pre>";
//     print_r($this->collection->getData());
//     die;
// }
}