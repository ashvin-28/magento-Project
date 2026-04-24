<?php

namespace Custommodule\StyleChange\Plugin;

use Magento\ConfigurableProduct\Block\Product\View\Type\Configurable;
use Magento\ConfigurableProduct\Model\Product\Type\Configurable as ConfigurableType;
use Magento\Catalog\Model\ProductRepository;
use Magento\Framework\Serialize\Serializer\Json;
use Magento\Framework\App\ResourceConnection;
use Psr\Log\LoggerInterface;

class ConfigurablePlugin
{
    /**
     * @var ProductRepository
     */
    protected $productRepository;

    /**
     * @var Json
     */
    protected $jsonSerializer;

    /**
     * @var ConfigurableType
     */
    protected $configurableType;

    /**
     * @var LoggerInterface
     */
    protected $logger;

    public function __construct(
        ProductRepository $productRepository,
        Json $jsonSerializer,
        ConfigurableType $configurableType,
        LoggerInterface $logger
    ) {
        $this->productRepository = $productRepository;
        $this->jsonSerializer = $jsonSerializer;
        $this->configurableType = $configurableType;
        $this->logger = $logger;
    }

    public function afterGetJsonConfig(Configurable $subject, $result)
    {
        try {
            $config = $this->jsonSerializer->unserialize($result);

            if (!isset($config['index'])) {
                return $result;
            }

            // Initialize customData array if not exists
            if (!isset($config['customData'])) {
                $config['customData'] = [];
            }

            // Get the current product
            $currentProduct = $subject->getProduct();

            if ($currentProduct && $currentProduct->getTypeId() == 'configurable') {
                // Get all associated simple products
                $childProducts = $this->configurableType->getUsedProducts($currentProduct);

                foreach ($childProducts as $product) {
                    $productId = $product->getId();

                    // Get style_general attribute value
                    $styleGeneral = $product->getData('style_general');

                    // If style_general is empty, try to get from attribute text
                    if (empty($styleGeneral)) {
                        if ($product->getResource()->getAttribute('style_general')) {
                            $styleGeneral = $product->getAttributeText('style_general');
                        }
                    }

                    // Store the style_general value
                    $config['customData'][$productId] = [
                        'style_general' => $styleGeneral ?: 'No style selected'
                    ];

                    // Also add to the product data for easier access
                    if (isset($config['index'][$productId])) {
                        $config['index'][$productId]['style_general'] = $styleGeneral;
                    }
                }

                // Log for debugging (remove in production)
                $this->logger->info('StyleGeneral Plugin - CustomData: ' . json_encode($config['customData']));
            }

            return $this->jsonSerializer->serialize($config);
        } catch (\Exception $e) {
            $this->logger->error('StyleGeneral Plugin Error: ' . $e->getMessage());
            return $result;
        }
    }
}
