<?php

namespace Custommodule\LoadMore\Block;

use Magento\Framework\View\Element\Template;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;
use Magento\Catalog\Helper\Image;
use Magento\Framework\Pricing\Helper\Data as PriceHelper;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Catalog\Model\Product\Visibility;
use Magento\Catalog\Model\Product\Attribute\Source\Status;

class ProductList extends Template
{
    protected $collectionFactory;
    protected $imageHelper;
    protected $priceHelper;
    protected $storeManager;
    protected $productVisibility;

    public function __construct(
        Template\Context $context,
        CollectionFactory $collectionFactory,
        Image $imageHelper,
        PriceHelper $priceHelper,
        StoreManagerInterface $storeManager,
        Visibility $productVisibility,
        array $data = []
    ) {
        $this->collectionFactory = $collectionFactory;
        $this->imageHelper = $imageHelper;
        $this->priceHelper = $priceHelper;
        $this->storeManager = $storeManager;
        $this->productVisibility = $productVisibility;
        parent::__construct($context, $data);
    }

    // public function getProducts()
    // {
    //     $page = (int)$this->getData('page') ?: 1;
    //     // echo $page;
    //     // die;
    //     $categoryId = (int)$this->getData('category_id');

    //     $collection = $this->collectionFactory->create();

    //     // ✅ Select only required attributes (performance)
    //     $collection->addAttributeToSelect([
    //         'name',
    //         'price',
    //         'small_image'
    //     ]);

    //     // ✅ Store filter
    //     $collection->addStoreFilter($this->storeManager->getStore()->getId());

    //     // ✅ Status filter (enabled products only)
    //     $collection->addAttributeToFilter(
    //         'status',
    //         Status::STATUS_ENABLED
    //     );

    //     // ✅ Visibility filter (catalog only products)
    //     $collection->setVisibility(
    //         $this->productVisibility->getVisibleInCatalogIds()
    //     );

    //     // ✅ Category filter
    //     if ($categoryId) {
    //         $collection->addCategoriesFilter(['in' => [$categoryId]]);
    //     }

    //     // ✅ Sorting (default)
    //     $collection->setOrder('entity_id', 'DESC');

    //     // ✅ Pagination
    //     $collection->setPageSize(6);
    //     $collection->setCurPage($page);

    //     return $collection;
    // }
    public function getProducts()
    {
        $page = (int)$this->getData('page') ?: 1;
        $categoryId = (int)$this->getData('category_id');

        $collection = $this->collectionFactory->create();

        // ✅ Required attributes
        $collection->addAttributeToSelect([
            'name',
            'price',
            'small_image'
        ]);

        // ✅ Store filter
        $collection->addStoreFilter();

        // ✅ Status filter
        $collection->addAttributeToFilter(
            'status',
            \Magento\Catalog\Model\Product\Attribute\Source\Status::STATUS_ENABLED
        );

        // ✅ Visibility filter
        $collection->setVisibility(
            $this->productVisibility->getVisibleInCatalogIds()
        );

        // ✅ CATEGORY FILTER (FIXED)
        if ($categoryId) {
            $collection->addCategoriesFilter(['in' => [$categoryId]]);
        }

        // ✅ VERY IMPORTANT → DISTINCT (fix duplicates)
        $collection->getSelect()->distinct(true);

        // ✅ STABLE SORTING
        $collection->setOrder('entity_id', 'DESC');

        // ✅ Pagination
        $collection->setPageSize(6);
        $collection->setCurPage($page);

        return $collection;
    }

    public function getImageUrl($product)
    {
        return $this->imageHelper
            ->init($product, 'category_page_grid')
            ->getUrl();
    }

    public function getProductPrice($product)
    {
        return $this->priceHelper
            ->currency($product->getFinalPrice(), true, false);
    }
}
