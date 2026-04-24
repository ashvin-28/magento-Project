<?php

namespace Custommodule\LabelGrid\Block\Product;

use Magento\Framework\View\Element\Template;
use Magento\Catalog\Model\Product;

// echo 123;
// die;
class Label extends Template
{
    /**
     * Parent block se product data fetch karne ke liye
     */
    public function getProduct()
    {

        $product = $this->getData('product');
        // echo '<pre>';
        // print_r($product);
        // die;
        if (!$product && $this->getParentBlock() && method_exists($this->getParentBlock(), 'getProduct')) {
            return $this->getParentBlock()->getProduct();
        }

        return $product;
    }

    public function getLabelData($product)
    {
        if (!$product || !($product instanceof Product)) {
            return [];
        }

        $labelIds = $product->getData('product_label');
        if (!$labelIds) {
            return [];
        }

        $ids = is_array($labelIds) ? $labelIds : explode(',', (string)$labelIds);
        $attribute = $product->getResource()->getAttribute('product_label');

        if (!$attribute) {
            return [];
        }

        $source = $attribute->getSource();
        $data = [];

        foreach ($ids as $id) {
            $labelName = $source->getOptionText($id);
            if ($labelName) {
                // Aap yahan apni logic ke hisab se colors/position set kar sakte hain
                $data[] = [
                    'name' => $labelName,
                    'color' => '#d11b1b',
                    'position' => 'top-left'
                ];
            }
        }
        return $data;
    }   
}
