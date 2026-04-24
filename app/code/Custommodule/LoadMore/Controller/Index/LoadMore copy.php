<?php

namespace Custommodule\LoadMore\Controller\Index;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;
use Magento\Catalog\Block\Product\ListProduct;

class LoadMore extends Action
{
    protected $collectionFactory;
    protected $listProduct;

    public function __construct(
        Context $context,
        CollectionFactory $collectionFactory,
        ListProduct $listProduct
    ) {
        $this->collectionFactory = $collectionFactory;
        $this->listProduct = $listProduct;
        parent::__construct($context);
    }

    public function execute()
    {
        $page = (int)$this->getRequest()->getParam('page');
        $collection = $this->collectionFactory->create();
        $collection->addAttributeToSelect('*');
        $collection->setPageSize(6);
        $collection->setCurPage($page);

        $html = '';

        foreach ($collection as $_product) {
            $html .= '<li class="product-item">';
            $html .= '<h3>' . $_product->getName() . '</h3>';
            $html .= '</li>';
        }

        return $this->getResponse()->setBody($html);
    }
}
