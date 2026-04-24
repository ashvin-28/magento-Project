<?php
namespace Custommodule\Adminemp\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class Gender implements OptionSourceInterface
{
    public function toOptionArray()
    {
        return [
            ['value' => 'male', 'label' => __('Male')],
            ['value' => 'female', 'label' => __('Female')],
        ];
    }
}