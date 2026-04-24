<?php

namespace Custommodule\Adminemp\Block\Adminhtml\Employee\Edit\Button;

use Magento\Framework\View\Element\UiComponent\Control\ButtonProviderInterface;
use Magento\Backend\Block\Widget\Context;

class Delete implements ButtonProviderInterface
{
    protected $context;

    public function __construct(Context $context)
    {
        $this->context = $context;
    }

    public function getButtonData()
    {
        $data = [];

        $id = $this->context->getRequest()->getParam('entity_id');

        if ($id) {
            $data = [
                'label' => __('Delete'),
                'class' => 'delete',
                'on_click' => 'deleteConfirm(\'Are you sure you want to delete this employee?\', \'' 
                    . $this->getDeleteUrl() . '\')',
                'sort_order' => 20,
            ];
        }

        return $data;
    }

    public function getDeleteUrl()
    {
        return $this->context->getUrlBuilder()->getUrl(
            'employee/index/delete',
            ['entity_id' => $this->context->getRequest()->getParam('entity_id')]
        );
    }
}