<?php

namespace Custommodule\LabelGrid\Block\Adminhtml\Label\Edit\Button;

use Magento\Framework\View\Element\UiComponent\Control\ButtonProviderInterface;

class Save implements ButtonProviderInterface
{
    public function getButtonData()
    {
        return [
            'label' => __('Save Label'),
            'class' => 'save primary',
            'data_attribute' => [
                'mage-init' => [
                    'buttonAdapter' => [
                        'actions' => [[
                            'targetName' => 'label_form.label_form',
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
