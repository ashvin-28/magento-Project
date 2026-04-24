<?php
namespace Custommodule\Adminemp\Controller\Adminhtml\Index;

use Magento\Backend\App\Action;

class NewAction extends Action
{
    public function execute()
    {
        return $this->_forward('edit');
    }
}