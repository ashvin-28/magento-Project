<?php

namespace Custommodule\Adminemp\Model\Employee;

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
        \Custommodule\Adminemp\Model\ResourceModel\Employee\CollectionFactory $collectionFactory,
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
    // ✅ ADD THIS METHOD
    public function addFilter(\Magento\Framework\Api\Filter $filter)
    {
        if ($filter->getField() === 'fulltext') {

            $value = $filter->getValue();

            $this->getCollection()->getSelect()->where(
                "MATCH(name, description, department, skills) AGAINST (? IN BOOLEAN MODE)",
                $value . '*'
            );

            return;
        }

        parent::addFilter($filter);
    }

    public function getData()
    {
        $items = $this->collection->getItems();

        $data = [];

        $mediaUrl = $this->storeManager
            ->getStore()
            ->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA);

        foreach ($items as $item) {

            $row = $item->getData();

            if (!empty($row['image'])) {

                // $imageUrl = $mediaUrl . 'employee/' . $row['image'];
                $imageUrl = $mediaUrl .  $row['image'];

                $row['image_src'] = $imageUrl;
                $row['image_alt'] = $row['name'] ?? '';
                $row['image_link'] = $this->urlBuilder->getUrl('employee/index/edit', ['entity_id' => $row['entity_id']]);
                $row['image_orig_src'] = $imageUrl;
            }

            $data[] = $row;
        }

        return [
            'totalRecords' => $this->collection->getSize(),
            'items' => $data
        ];
    }
}
