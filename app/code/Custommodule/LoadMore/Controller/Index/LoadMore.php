<?php

// namespace Custommodule\LoadMore\Controller\Index;

// use Magento\Framework\App\Action\Action;
// use Magento\Framework\App\Action\Context;
// use Magento\Framework\View\LayoutFactory;

// class Loadmore extends Action
// {
//     protected $layoutFactory;

//     public function __construct(
//         Context $context,
//         LayoutFactory $layoutFactory
//     ) {
//         $this->layoutFactory = $layoutFactory;
//         parent::__construct($context);
//     }

//     public function execute()
//     {
//         $page = (int)$this->getRequest()->getParam('page');
//         $categoryId = (int)$this->getRequest()->getParam('category_id');

//         $layout = $this->layoutFactory->create();

//         $block = $layout->createBlock(
//             \Custommodule\LoadMore\Block\ProductList::class
//         )->setData([
//             'page' => $page,
//             'category_id' => $categoryId
//         ])->setTemplate('Custommodule_LoadMore::product_list.phtml');

//         return $this->getResponse()->setBody($block->toHtml());
//     }
// }
namespace Custommodule\LoadMore\Controller\Index;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\Result\RawFactory;
use Magento\Framework\View\LayoutFactory;

class LoadMore extends Action
{
    protected $resultRawFactory;
    protected $layoutFactory;

    public function __construct(
        Context $context,
        RawFactory $resultRawFactory,
        LayoutFactory $layoutFactory
    ) {
        $this->resultRawFactory = $resultRawFactory;
        $this->layoutFactory = $layoutFactory;
        parent::__construct($context);
    }

    public function execute()
    {
        $page = (int)$this->getRequest()->getParam('page');
        $categoryId = (int)$this->getRequest()->getParam('category_id');

        $layout = $this->layoutFactory->create();

        $block = $layout->createBlock(
            \Custommodule\LoadMore\Block\ProductList::class
        )->setTemplate('Custommodule_LoadMore::product_list.phtml')
            ->setData('page', $page)
            ->setData('category_id', $categoryId);


        $html = $block->toHtml();
        return $this->resultRawFactory->create()->setContents($html);
    }
}
