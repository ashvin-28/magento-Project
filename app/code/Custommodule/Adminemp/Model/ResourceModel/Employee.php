<?php
namespace Custommodule\Adminemp\Model\ResourceModel;

class Employee extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{
    protected function _construct()
    {
        $this->_init('adminemp_employee', 'entity_id');
    }
}