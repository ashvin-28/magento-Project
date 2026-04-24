<?php

namespace Custommodule\LoadMore\Block;

use Magento\Framework\View\Element\Template;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;

class ProductList extends Template
{
    protected $collectionFactory;

    public function __construct(
        Template\Context $context,
        CollectionFactory $collectionFactory,
        array $data = []
    ) {
        $this->collectionFactory = $collectionFactory;
        parent::__construct($context, $data);
    }

    public function getProducts()
    {
        $page = $this->getData('page');
        $categoryId = $this->getData('category_id');

        $collection = $this->collectionFactory->create();
        $collection->addAttributeToSelect('*');

        if ($categoryId) {
            $collection->addCategoriesFilter(['in' => $categoryId]);
        }

        $collection->setPageSize(6);
        $collection->setCurPage($page);

        return $collection;
    }
}
