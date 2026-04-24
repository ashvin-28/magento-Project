<?php

namespace Custommodule\LoadMore\Block;

use Magento\Framework\View\Element\Template;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;
use Magento\Catalog\Helper\Image;
use Magento\Framework\Pricing\Helper\Data as PriceHelper;

class ProductList extends Template
{
    protected $collectionFactory;
    protected $imageHelper;
    protected $priceHelper;

    public function __construct(
        Template\Context $context,
        CollectionFactory $collectionFactory,
        Image $imageHelper,
        PriceHelper $priceHelper,
        array $data = []
    ) {
        $this->collectionFactory = $collectionFactory;
        $this->imageHelper = $imageHelper;
        $this->priceHelper = $priceHelper;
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

    public function getImageUrl($product)
    {
        return $this->imageHelper->init($product, 'category_page_grid')->getUrl();
    }

    public function getProductPrice($product)
    {
        return $this->priceHelper->currency($product->getFinalPrice(), true, false);
    }
}
