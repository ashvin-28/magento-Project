<?php

namespace Custommodule\LabelGrid\Controller\Adminhtml\Index;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Custommodule\LabelGrid\Model\LabelFactory;
use Magento\Framework\Exception\LocalizedException;

class Save extends Action
{
    protected $labelFactory;

    public function __construct(
        Context $context,
        LabelFactory $labelFactory
    ) {
        parent::__construct($context);
        $this->labelFactory = $labelFactory;
    }

    public function execute()
    {
        $data = $this->getRequest()->getPostValue();
        $resultRedirect = $this->resultRedirectFactory->create();

        if ($data) {
            
            $id = $this->getRequest()->getParam('label_id');
            $model = $this->labelFactory->create();

            if ($id) {
                $model->load($id);
                if (!$model->getId()) {
                    $this->messageManager->addErrorMessage(__('This label no longer exists.'));
                    return $resultRedirect->setPath('*/*/');
                }
            }

            
            $model->setData($data);

            try {
                $model->save();
                $this->messageManager->addSuccessMessage(__('The label has been saved.'));

                if ($this->getRequest()->getParam('back')) {
                    return $resultRedirect->setPath('*/*/edit', ['label_id' => $model->getId()]);
                }

                return $resultRedirect->setPath('*/*/');
            } catch (LocalizedException $e) {
                $this->messageManager->addErrorMessage($e->getMessage());
            } catch (\Exception $e) {
                $this->messageManager->addExceptionMessage($e, __('Something went wrong while saving the label.'));
            }

            return $resultRedirect->setPath('*/*/edit', ['label_id' => $id]);
        }

        return $resultRedirect->setPath('*/*/');
    }
}
