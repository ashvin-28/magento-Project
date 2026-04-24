<?php

namespace Custommodule\LabelGrid\Plugin;

use Magento\Catalog\Block\Product\ListProduct;
use Magento\Framework\View\LayoutInterface;
use Magento\Catalog\Model\Product;

class AddLabelToProductList
{
    protected $layout;

    public function __construct(
        LayoutInterface $layout
    ) {
        $this->layout = $layout;
    }


    public function afterGetProductDetailsHtml(
        ListProduct $subject,
        $result,
        Product $product
    ) {
        $labelBlock = $this->layout->getBlock('category.product.label');

        if ($labelBlock) {
            $labelBlock->setProduct($product);

            $labelHtml = $labelBlock->toHtml();

            return $labelHtml . $result;
        }

        return $result;
    }
}
