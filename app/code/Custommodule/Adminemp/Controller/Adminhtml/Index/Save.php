<?php

namespace Custommodule\Adminemp\Controller\Adminhtml\Index;

use Magento\Backend\App\Action;

class Save extends Action
{
    protected $employeeFactory;

    public function __construct(
        Action\Context $context,
        \Custommodule\Adminemp\Model\EmployeeFactory $employeeFactory
    ) {
        parent::__construct($context);
        $this->employeeFactory = $employeeFactory;
    }

    public function execute()
    {
        $data = $this->getRequest()->getPostValue();

        if ($data) {
            if (empty($data['entity_id'])) {
                unset($data['entity_id']);
            }

            // if (isset($data['image'][0]['name'])) {
            //     $data['image'] =  $data['image'][0]['name'];
            //     // $data['image'] = 'employee/' . $data['image'][0]['name'];
            // } else {
            //     unset($data['image']);
            // }
            // if (isset($data['image'][0]['name']) && isset($data['image'][0]['tmp_name'])) {
            //     // new upload
            //     $data['image'] = $data['image'][0]['name'];

            // } elseif (isset($data['image'][0]['name'])) {
            //     // old image (no change)
            //     $data['image'] = $data['image'][0]['name'];

            // } else {
            //     // ❌ removed image
            //     $data['image'] = null;
            // }
            if (isset($data['image'][0])) {


                if (isset($data['image'][0]['tmp_name'])) {
                    $data['image'] = 'employee/' . $data['image'][0]['name'];
                } elseif (isset($data['image'][0]['url'])) {
                    $imageUrl = $data['image'][0]['url'];
                    $mediaPath = strstr($imageUrl, '/media/');

                    if ($mediaPath) {
                        $mediaPath = str_replace('/media/', '', $mediaPath);
                        $mediaPath = str_replace('.renditions/', '', $mediaPath);

                        $data['image'] = $mediaPath;
                    }
                } elseif (isset($data['image'][0]['name'])) {
                    $data['image'] = $data['image'][0]['name'];
                }
            } else {
                $data['image'] = null;
            }

            if (isset($data['skills']) && is_array($data['skills'])) {
                $data['skills'] = implode(',', $data['skills']);
            }

            if (isset($data['dob'])) {
                if ($data['dob'] == 'Invalid date' || empty($data['dob'])) {
                    $data['dob'] = null;
                } else {
                    $data['dob'] = date('Y-m-d', strtotime($data['dob']));
                }
            }
            // if (!empty($data['dob'])) {
            //         try {
            //             $date = new \DateTime($data['dob']);
            //             $data['dob'] = $date->format('Y-m-d');
            //         } catch (\Exception $e) {
            //             $data['dob'] = null;
            //         }
            //     } else {
            //         $data['dob'] = null;
            //     }

            $model = $this->employeeFactory->create();
            // echo get_class($model); die;

            if (!empty($data['entity_id'])) {
                $model->load($data['entity_id']);
            }
            //    echo "<pre>";print_r($data);die;

            try {
                $model->setData($data);

                $model->save();
                // echo $model->getId(); die;
                // echo "Saved"; die;
            } catch (\Exception $e) {
                echo $e->getMessage();
                die;
            }
            $this->messageManager->addSuccessMessage(__('Saved Successfully'));
        }

        // return $this->_redirect('*/*/');
        // return $this->_redirect('*/*/', [
        //     'entity_id' => $model->getId()
        // ]);
        $back = $this->getRequest()->getParam('back');

        if ($back == 'edit') {
            return $this->_redirect('*/*/edit', [
                'entity_id' => $model->getId(),
                '_current' => true
            ]);
        }

        return $this->_redirect('*/*/');
    }
}
