<?php

namespace Custommodule\Mymodule\Plugin\Product\View\Type;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\MediaGallery\Model\Asset\Command\GetById;

class ConfigurablePlugin
{
    protected $productRepository;
    public function __construct(
        ProductRepositoryInterface $productRepository,
    ) {
        $this->productRepository = $productRepository;
    }
    public function afterGetJsonConfig(
        \Magento\ConfigurableProduct\Block\Product\View\Type\Configurable $subject,
        $result
    ) {
        $config = json_decode($result, true);
        $parentProduct = $subject->getProduct();
        foreach ($subject->getAllowProducts() as $product) {
            $productId = $product->getId();
            $childProduct =  $this->productRepository->getById($productId);
            $style_general = $childProduct->getAttributeText('style_general');
            if (!$style_general) {

                $style_general = $parentProduct->getAttributeText('style_general');
            }
            $material = $childProduct->getAttributeText('material');
            if (!$material) {

                $material = $parentProduct->getAttributeText('material');
            }
            $pattern = $childProduct->getAttributeText('pattern');
            if (!$pattern) {

                $pattern = $parentProduct->getAttributeText('pattern');
            }
            $climate = $childProduct->getAttributeText('climate');
            if (!$climate) {

                $climate = $parentProduct->getAttributeText('climate');
            }
            $eco_collection = $childProduct->getAttributeText('eco_collection');
            if (!$eco_collection) {

                $eco_collection = $parentProduct->getAttributeText('eco_collection');
            }

            $customValue = [$style_general, $material, $pattern, $climate, $eco_collection];
            // $writer = new \Zend_Log_Writer_Stream(BP . '/var/log/customfile.log');
            // $logger = new \Zend_Log();
            // $logger->addWriter($writer);

            $childData = $childProduct->getData();

            $config['material'][$productId] = [
                'childData' => $childData,
                'customValue' => $customValue
            ];
        }

        return json_encode($config);
    }
}
