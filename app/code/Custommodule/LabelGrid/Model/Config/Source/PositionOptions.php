<?php

namespace Custommodule\LabelGrid\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

/**
 * Class PositionOptions
 */
class PositionOptions implements OptionSourceInterface
{
    /**
     * @return array
     */
    public function toOptionArray()
    {
        return [
            ['value' => 'top-left', 'label' => __('Top Left')],
            ['value' => 'top-right', 'label' => __('Top Right')],
            ['value' => 'bottom-left', 'label' => __('Bottom Left')],
            ['value' => 'bottom-right', 'label' => __('Bottom Right')],
            ['value' => 'center', 'label' => __('Center')],
        ];
    }
}
