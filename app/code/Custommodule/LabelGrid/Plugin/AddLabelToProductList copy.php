<?php

namespace Custommodule\LabelGrid\Plugin;

use Magento\Catalog\Block\Product\ListProduct;
use Magento\Framework\View\LayoutInterface;

class AddLabelToProductList
{
    protected $layout;

    public function __construct(
        LayoutInterface $layout
    ) {
        $this->layout = $layout;
    }

    public function afterToHtml(
        ListProduct $subject,
        $result
    ) {
        $labelBlock = $this->layout->getBlock('category.product.label');
        // echo "<pre>";
        // print_r($labelBlock);
        // die;
        if (!$labelBlock) {
            return $result;
        }

        $productCollection = $subject->getLoadedProductCollection();
        // echo "<pre>";
        // print_r($productCollection);
        // die;
        
        $labelHtml = [];
        foreach ($productCollection as $product) {
            $labelBlock->setProduct($product);
            $labelHtml[$product->getId()] = $labelBlock->toHtml();
        }

        // Inject labels into the result using JavaScript
        $script = '<script type="text/javascript">
            require(["jquery", "domReady!"], function($) {
                var labels = ' . json_encode($labelHtml) . ';
                $.each(labels, function(productId, labelHtml) {
                    var $productItem = $(".product-item-info[data-product-id=\'" + productId + "\'], .product-item-info:has([data-product-id=\'" + productId + "\'])");
                    if ($productItem.length === 0) {
                        $productItem = $(".product-item-info").filter(function() {
                            return $(this).find(".product-item-link").attr("href") && 
                                   $(this).find(".product-item-link").attr("href").indexOf("product/" + productId) > -1;
                        });
                    }
                    if ($productItem.length && labelHtml) {
                        var $photo = $productItem.find(".product-item-photo");
                        if ($photo.length && !$photo.next(".product-labels-wrapper").length) {
                            $photo.after(labelHtml);
                        }
                    }
                });
            });
        </script>';

        return $result . $script;
    }
}
