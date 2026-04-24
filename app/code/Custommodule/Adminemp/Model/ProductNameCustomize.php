<?php

namespace Custommodule\Adminemp\Model;

use Magento\Catalog\Model\ProductRepository as CoreProductRepository;
use Magento\Catalog\Api\Data\ProductInterface;

class ProductNameCustomize extends CoreProductRepository
{


    public function get($sku, $editMode = false, $storeId = null, $forceReload = false)
    {
        $product = parent::get($sku, $editMode, $storeId, $forceReload);

        $productName = $product->getName();
        $product->setName("add new Product Name: " . $productName);

        return $product;
    }

    public function save(ProductInterface $product, $saveOptions = false)
    {
        $currentPrice = $product->getPrice();
        $product->setPrice($currentPrice + 5);
        return parent::save($product, $saveOptions);
    }
}
