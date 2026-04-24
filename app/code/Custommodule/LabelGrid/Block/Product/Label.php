<?php

namespace Custommodule\LabelGrid\Block\Product;

use Magento\Framework\View\Element\Template;
use Magento\Catalog\Model\Product;
use Custommodule\LabelGrid\Model\Config\Source\ProductLabels as ProductLabelsSource;

class Label extends Template
{
    protected $productLabelsSource;
    protected $product;

    public function __construct(
        Template\Context $context,
        ProductLabelsSource $productLabelsSource,
        array $data = []
    ) {
        $this->productLabelsSource = $productLabelsSource;
        parent::__construct($context, $data);
    }

    public function setProduct($product)
    {
        $this->product = $product;

        return $this;
    }
    public function getProduct()
    {
        return $this->product;
    }

    public function getLabelData()
    {
        if (!$this->product) {
            return [];
        }

        $labelIds = $this->product->getData('product_label');

        if (!$labelIds) {
            return [];
        }
    
        $ids = is_array($labelIds) ? $labelIds : explode(',', (string)$labelIds);

        $data = [];
        foreach ($ids as $id) {
            $id = trim($id);
            if ($id) {
                $optionData = $this->productLabelsSource->getOptionData($id);
                if ($optionData) {
                    $data[] = [
                        'name' => $optionData['name'] ?? $optionData['label'] ?? '',
                        'color' => $optionData['color'] ?? '#d11b1b',
                        'position' => $optionData['position'] ?? 'top-left',
                        'label_id' => $id
                    ];
                }
            }
        }

        return $data;
    }
}
