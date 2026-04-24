<?php

namespace Custommodule\Mymodule\Block;

use Magento\Framework\View\Element\Template;

class Index extends Template
{
    // public function _prepareLayout()
    // {   
    //     // echo 45454; die;      
    //     parent::_prepareLayout();
    //     $this->pageConfig->getTitle()->set(__('First Hello World Module'));
    //     return $this;
    // }
    public function getHelloWorldText()
    {
        $color_map = "color_map";
        return $color_map;
    }
    public function calculateSum($num1, $num2)
    {
        return $num1 + $num2;
    }
}
