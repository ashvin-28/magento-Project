<?php

namespace Custommodule\Adminemp\Model\ResourceModel\Employee;

class Collection extends \Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection
{
    protected function _construct()
    {
        $this->_init(
            \Custommodule\Adminemp\Model\Employee::class,
            \Custommodule\Adminemp\Model\ResourceModel\Employee::class
        );
    }
}
