<?php

namespace Custommodule\Adminemp\Plugin;

use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Catalog\Api\Data\ProductSearchResultsInterface;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Catalog\Api\Data\ProductExtensionInterfaceFactory;

class ProductRepositoryPlugin
{
    protected $productExtensionFactory;

    public function __construct(
        ProductExtensionInterfaceFactory $productExtensionFactory
    ) {
        $this->productExtensionFactory = $productExtensionFactory;
    }

    /**
     * @param ProductRepositoryInterface $subject
     * @param ProductSearchResultsInterface $searchResults
     * @return ProductSearchResultsInterface
     */
    public function afterGetList(
        ProductRepositoryInterface $subject,
        ProductSearchResultsInterface $searchResults
    ) {
        $products = $searchResults->getItems();

        foreach ($products as $product) {

            $this->setCustomAttribute($product);
            // echo "<pre>";
            // print_r($this->setCustomAttribute($product));
            // die;
        }
        // $searchResults->setItems($products);
        return $searchResults;
    }


    /**
     * @param ProductInterface $product
     * @return void
     */
    private function setCustomAttribute(ProductInterface $product)
    {
        $extensionAttributes = $product->getExtensionAttributes();

        // Initialize extension attributes if they don't exist
        if ($extensionAttributes === null) {
            // This requires you to have a factory for extension attributes
            // or use the product model to create them.
            $extensionAttributes = $this->productExtensionFactory->create();
        }

        // Set your custom data
        $customData = "Custom Value for " . $product->getSku();
        $extensionAttributes->setCustomProductData($customData);
        // echo "<pre>";
        // print_r($extensionAttributes);
        // die;
        $product->setExtensionAttributes($extensionAttributes);
    }
}
