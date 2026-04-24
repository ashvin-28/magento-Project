<?php

namespace Custommodule\Mymodule\Controller\Account;

class LoginPost extends \Magento\Customer\Controller\Account\LoginPost
{

    public function execute()
    {
        $result = parent::execute();

        $this->messageManager->addSuccessMessage(
            __('Login Successful')
        );

        $result->setPath('');

        return $result;
    }
}
