<?php

namespace Custommodule\Adminemp\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class Department implements OptionSourceInterface
{
    public function toOptionArray()
    {
        return [
            ['value' => 'hr', 'label' => __('HR')],
            ['value' => 'it', 'label' => __('IT')],
            ['value' => 'sales', 'label' => __('Sales')],
        ];
    }
}