<?php

namespace Custommodule\LabelGrid\Model\ResourceModel\Label;

class Collection extends \Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection
{
    protected function _construct()
    {
        $this->_init(
            \Custommodule\LabelGrid\Model\Label::class,
            \Custommodule\LabelGrid\Model\ResourceModel\Label::class
        );
    }
}
