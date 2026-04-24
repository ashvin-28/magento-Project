<?php

namespace Custommodule\LabelGrid\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class ColorOptions implements OptionSourceInterface
{

    public function toOptionArray()
    {
        return [
            ['value' => '#ff0000', 'label' => __('Red')],
            ['value' => '#00ff00', 'label' => __('Green')],
            ['value' => '#0000ff', 'label' => __('Blue')],
            ['value' => '#ffff00', 'label' => __('Yellow')],
            ['value' => '#000000', 'label' => __('Black')],
        ];
    }
}
