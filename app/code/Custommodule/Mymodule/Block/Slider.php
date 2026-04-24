<?php
namespace Custommodule\Mymodule\Block;

use Magento\Framework\View\Element\Template;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;

class Slider extends Template
{
    protected $productCollectionFactory;

    public function __construct(
        Template\Context $context,
        CollectionFactory $productCollectionFactory,
        array $data = []
    ) {
        $this->productCollectionFactory = $productCollectionFactory;
        parent::__construct($context, $data);
     }

    public function getSliderProducts()
    {
        $collection = $this->productCollectionFactory->create();
        // echo '<pre>';print_r($collection);die;
        $collection->addAttributeToSelect('*');
        // echo "<pre>";print_r($collection->addAttributeToFilter('show_in_slider', 1));die;
        $collection->addAttributeToFilter('show_in_slider', 1);

        $collection->setPageSize(10);
         
        return $collection;
    }
}   
?>