<?php

namespace Custommodule\LabelGrid\Model\Label;

use Magento\Ui\DataProvider\AbstractDataProvider;
use Magento\Framework\App\RequestInterface;

class LabelDataProvider extends AbstractDataProvider
{
    protected $collection;
    protected $loadedData;
    protected $request;

    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        RequestInterface $request,
        \Custommodule\LabelGrid\Model\ResourceModel\Label\CollectionFactory
        $collectionFactory,
        array $meta = [],
        array $data = []
    ) {
        $this->request = $request;
        $this->collection = $collectionFactory->create();
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
    }

    public function getData()
    {
        if (isset($this->loadedData)) {
            return $this->loadedData;
        }

        $items = $this->collection->getItems();
        foreach ($items as $item) {
            // This ensures the data is keyed by the ID for the form to 'find' it
            $this->loadedData[$item->getId()] = $item->getData();
        }

        // CRITICAL: Handle the "New" record case
        $data = $this->request->getPostValue();
        if (!empty($data)) {
            $id = isset($data['label_id']) ? $data['label_id'] : null;
            $this->loadedData[$id] = $data;
        }

        return $this->loadedData;
    }
}
