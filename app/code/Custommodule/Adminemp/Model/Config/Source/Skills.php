<?php
namespace Custommodule\Adminemp\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class Skills implements OptionSourceInterface
{
    public function toOptionArray()
    {
        return [
            ['value' => 'playing', 'label' => __('Playing')],
            ['value' => 'reading', 'label' => __('Reading')],
            ['value' => 'travelling', 'label' => __('Travelling')],
        ];
    }
}