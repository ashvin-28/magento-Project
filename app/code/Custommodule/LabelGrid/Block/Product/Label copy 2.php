<?php

namespace Custommodule\LabelGrid\Block\Product;

// echo 123;
// die;

use Magento\Framework\View\Element\Template;
use Magento\Catalog\Model\Product;

class Label extends Template
{
    public function hello()
    {
        echo "hello";
        die;
    }


    public function getLabelData($product)
    {
        // echo 12;
        // die;
        // echo '<pre>';
        // print_r($product);
        // die;
        if (!$product || !($product instanceof Product)) {
            return [];
        }

        $labelIds = $product->getData('product_label');
        // echo '<pre>';
        // print_r($labelIds);
        // die;
        if (!$labelIds) {
            return [];
        }

        $ids = is_array($labelIds) ? $labelIds : explode(',', (string)$labelIds);

        $attribute = $product->getResource()->getAttribute('product_label');
        // echo '<pre>';
        // print_r($attribute);
        // die;
        if (!$attribute) {
            return [];
        }

        $source = $attribute->getSource();
        // echo '<pre>';
        // print_r($source);
        // die;
        $data = [];
        foreach ($ids as $id) {
            $info = $source->getOptionData($id);
            // echo '<pre>';
            // print_r($info);
            // die;
            if ($info) {
                $data[] = $info;
            }
        }
        // echo '<pre>';
        // print_r($data);
        // die;
        return $data;
    }
}
