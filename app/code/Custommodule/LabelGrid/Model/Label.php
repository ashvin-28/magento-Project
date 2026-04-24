<?php

namespace Custommodule\LabelGrid\Model;

class Label extends \Magento\Framework\Model\AbstractModel
{
    protected function _construct()
    {
        $this->_init(\Custommodule\LabelGrid\Model\ResourceModel\Label::class);
    }
}
