<?php

namespace Custommodule\Adminemp\Block\Adminhtml\Employee\Edit\Button;

use Magento\Framework\View\Element\UiComponent\Control\ButtonProviderInterface;

class Save implements ButtonProviderInterface
{
    public function getButtonData()
    {
        return [
            'label' => __('Save Employee'),
            'class' => 'save primary',
            'data_attribute' => [
                'mage-init' => [
                    'buttonAdapter' => [
                        'actions' => [[
                            'targetName' => 'employee_form.employee_form',
                            'actionName' => 'save',
                            'params' => [false],
                        ]]
                    ]
                ]
            ],
            'sort_order' => 90
        ];
    }
}