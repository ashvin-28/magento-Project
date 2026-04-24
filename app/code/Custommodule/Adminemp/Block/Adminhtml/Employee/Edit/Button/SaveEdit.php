<?php

namespace Custommodule\Adminemp\Block\Adminhtml\Employee\Edit\Button;

use Magento\Framework\View\Element\UiComponent\Control\ButtonProviderInterface;

class SaveEdit implements ButtonProviderInterface
{
    public function getButtonData()
    {
        return [
            'label' => __('Save & Continue Edit'),
            'class' => 'save primary',
            'data_attribute' => [
                'mage-init' => [
                    'buttonAdapter' => [
                        'actions' => [[
                            'targetName' => 'employee_form.employee_form',
                            'actionName' => 'save',
                            'params' => [
                                true,
                                ['back' => 'edit']
                            ],
                        ]]
                    ]
                ]
            ],
            'sort_order' => 80
        ];
    }
}
