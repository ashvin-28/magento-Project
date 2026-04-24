<?php
namespace Custommodule\Mymodule\Model;
use Magento\Framework\Model\AbstractModel;
use Custommodule\Mymodule\Model\ResourceModel\Employee as ResourceModel;

class Employee extends AbstractModel
{   
    protected function _construct()
    {
    // echo 4545; die;
        $this->_init(ResourceModel::class);
    }
}