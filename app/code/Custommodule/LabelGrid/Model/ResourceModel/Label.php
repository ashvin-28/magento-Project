<?php

namespace Custommodule\LabelGrid\Model\ResourceModel;

class Label extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{
    protected function _construct()
    {
        $this->_init('labels', 'label_id');
    }
}
