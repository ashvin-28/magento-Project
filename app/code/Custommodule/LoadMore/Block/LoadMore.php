<?php

namespace Custommodule\LoadMore\Block;

use Magento\Framework\View\Element\Template;
use Magento\Framework\Registry;

class LoadMore extends Template
{
    protected $registry;

    public function __construct(
        Template\Context $context,
        Registry $registry,
        array $data = []
    ) {
        $this->registry = $registry;
        parent::__construct($context, $data);
    }

    public function getCurrentCategoryId()
    {
        $category = $this->registry->registry('current_category');
        return $category ? $category->getId() : 0;
    }
}
