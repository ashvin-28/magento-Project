<?php

namespace Custommodule\LabelGrid\Controller\Adminhtml\Index;

use Magento\Backend\App\Action;

class Save extends Action
{
    protected $labelFactory;

    public function __construct(
        Action\Context $context,
        \Custommodule\LabelGrid\Model\LabelFactory $labelFactory
    ) {
        parent::__construct($context);
        $this->labelFactory = $labelFactory;
    }

    public function execute()
    {
        $data = $this->getRequest()->getPostValue();

        if ($data) {
            if (empty($data['label_id'])) {
                unset($data['label_id']);
            }
            $model = $this->labelFactory->create();

            if (!empty($data['label_id'])) {
                $model->load($data['label_id']);
            }

            try {
                $model->setData($data);

                $model->save();
            } catch (\Exception $e) {
                echo $e->getMessage();
                die;
            }
            $this->messageManager->addSuccessMessage(__('Saved Successfully'));
        }


        $back = $this->getRequest()->getParam('back');

        if ($back == 'edit') {
            return $this->_redirect('*/*/edit', [
                'label_id' => $model->getId(),
                '_current' => true
            ]);
        }

        return $this->_redirect('*/*/');
    }
}
