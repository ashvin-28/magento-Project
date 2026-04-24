<?php

namespace Custommodule\LabelGrid\Controller\Adminhtml\Index;

use Magento\Backend\App\Action;

class Delete extends Action
{
    protected $labelFactory;

    public function __construct(
        Action\Context $context,
        \Custommodule\LabelGrid\Model\LabelFactory $LabelFactory
    ) {
        parent::__construct($context);
        $this->labelFactory = $LabelFactory;
    }

    public function execute()
    {
        $id = $this->getRequest()->getParam('label_id');

        if ($id) {
            try {
                $model = $this->labelFactory->create()->load($id);
                $model->delete();

                $this->messageManager->addSuccessMessage(__('Label deleted successfully'));
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage(__('Error while deleting'));
            }
        }

        return $this->_redirect('*/*/');
    }
}
