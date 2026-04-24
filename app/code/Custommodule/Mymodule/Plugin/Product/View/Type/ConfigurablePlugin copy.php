<?php

namespace Custommodule\Mymodule\Plugin\Product\View\Type;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\MediaGallery\Model\Asset\Command\GetById;

class ConfigurablePlugin
{
    protected $productRepository;
    public function __construct(
        ProductRepositoryInterface $productRepository
    ) {
        $this->productRepository = $productRepository;
    }
    public function afterGetJsonConfig(
        \Magento\ConfigurableProduct\Block\Product\View\Type\Configurable $subject,
        $result
    ) {
        $config = json_decode($result, true);

        foreach ($subject->getAllowProducts() as $product) {
            $productId = $product->getId();

            $childProduct =  $this->productRepository->getById($productId);
            // $childId = $childProduct->getId();
            // $customAttrValue = $product->getResource()->getAttribute('material')->getFrontend()->getValue($product);
            // $customAttrValueTwo = $childProduct->getResource()->getAttribute('material')->getFrontend()->getValue($childProduct);
            $customAttrValue = $childProduct->getAttributeText('material');



            $writer = new \Zend_Log_Writer_Stream(BP . '/var/log/customfile.log');
            $logger = new \Zend_Log();
            $logger->addWriter($writer);
            $logger->info('Product Id: ' . $productId);
            // $logger->info('child Id: ' . $childId);

            // $logger->info('hello log');
            // $logger->info('Product Id: ' . $productId);
            // $logger->info('customAttrValue: ' . $customAttrValue);
            // $logger->info('customAttrValue m2: ' . $product->getMaterial());
            // $logger->info('customAttrValue m3: ' . $childProduct->getMaterial());
            // $logger->info('customAttrValue m4: ' . $childProduct->getAttributeText('material'));

            $logger->info('product data: ' . print_r($childProduct->getData(), true));

            $childData = $childProduct->getData();
            // $attributeValue = $childProduct->getAttributeText($childData);
            // $logger->info('child Data material: ' . $childProduct->getAttributeText($childProduct));
            // $logger->info('child: ' . print_r($childProduct->getData()), true);

            // $config['custom_attributes'][$productId] = [
            //     'value' => $customAttrValue,
            //     'label' => 'Material'
            // ];
            // $config['material'][$productId] = $customAttrValue;
            $config['material'][$productId] = $childData;
        }

        return json_encode($config);
    }
}
