<?php

namespace Custommodule\StyleChange\Plugin;


use Magento\ConfigurableProduct\Block\Product\View\Type\Configurable;
use Magento\Catalog\Api\ProductRepositoryInterface;

class ConfigurablePlugin
{
    protected $productRepository;

    public function __construct(ProductRepositoryInterface $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    public function afterGetJsonConfig(Configurable $subject, $result)
    {
        $config = json_decode($result, true);

        if (!isset($config['index'])) {
            return $result;
        }

        foreach ($config['index'] as $productId => $attributes) {

            $product = $this->productRepository->getById($productId);


            $config['customData'][$productId] = [
                'style_general' => $product->getAttributeText('style_general')
            ];
        }

        return json_encode($config);
    }
}
