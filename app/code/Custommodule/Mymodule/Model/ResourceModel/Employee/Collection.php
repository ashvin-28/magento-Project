<?php
namespace Custommodule\Mymodule\Model\ResourceModel\Employee;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;
use Custommodule\Mymodule\Model\Employee as Model;
use Custommodule\Mymodule\Model\ResourceModel\Employee as ResourceModel;

class Collection extends AbstractCollection
{
protected function _construct()
{
$this->_init(Model::class, ResourceModel::class);
}
}