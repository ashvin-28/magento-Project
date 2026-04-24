<?php

namespace Custommodule\LabelGrid\Model\Label;

use Magento\Ui\DataProvider\AbstractDataProvider;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Framework\UrlInterface;

class DataProvider extends AbstractDataProvider
{
    protected $collection;
    protected $storeManager;
    protected $urlBuilder;

    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        \Custommodule\LabelGrid\Model\ResourceModel\Label\CollectionFactory $collectionFactory,
        StoreManagerInterface $storeManager,
        UrlInterface $urlBuilder,
        array $meta = [],
        array $data = []
    ) {
        $this->collection = $collectionFactory->create();
        $this->storeManager = $storeManager;
        $this->urlBuilder = $urlBuilder;
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
    }

    // public function addFilter(\Magento\Framework\Api\Filter $filter)
    // {
    //     if ($filter->getField() === 'fulltext') {

    //         $value = $filter->getValue();

    //         $this->getCollection()->getSelect()->where(
    //             "MATCH(name, overview, department, skills) AGAINST (? IN BOOLEAN MODE)",
    //             $value . '*'
    //         );

    //         return;
    //     }

    //     parent::addFilter($filter);
    // }

    public function getData()
    {
        $items = $this->collection->getItems();

        $data = [];



        foreach ($items as $item) {

            $row = $item->getData();


            $data[] = $row;
        }

        return [
            'totalRecords' => $this->collection->getSize(),
            'items' => $data
        ];
    }
}
