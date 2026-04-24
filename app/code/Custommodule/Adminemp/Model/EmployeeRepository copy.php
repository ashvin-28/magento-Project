<?php

namespace Custommodule\Adminemp\Model;

use Custommodule\Adminemp\Api\EmployeeRepositoryInterface;
// use Custommodule\Adminemp\Api\Data\EmployeeSearchResultsInterfaceFactory;
use Custommodule\Adminemp\Model\EmployeeFactory;
use Custommodule\Adminemp\Model\ResourceModel\Employee\CollectionFactory;
use Custommodule\Adminemp\Model\ResourceModel\Employee;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface;
use Magento\Framework\Api\SearchResults;


class EmployeeRepository implements EmployeeRepositoryInterface
{
    protected $collectionFactory;
    protected $employeeFactory;
    protected $resource;
    protected $storeManager;
    protected $collectionProcessor;
    protected $searchResults;
    // protected $searchResultsFactory;

    public function __construct(
        CollectionFactory $collectionFactory,
        EmployeeFactory $employeeFactory,
        Employee $resource,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        CollectionProcessorInterface $collectionProcessor,
        SearchResults $searchResults,
        // SearchResults $searchResultsFactory
    ) {
        $this->collectionFactory = $collectionFactory;
        $this->employeeFactory = $employeeFactory;
        $this->resource = $resource;
        $this->storeManager = $storeManager;
        $this->collectionProcessor = $collectionProcessor;
        $this->searchResults = $searchResults;
        // $this->searchResultsFactory = $searchResultsFactory;
    }

    public function getList()
    {
        $collection = $this->collectionFactory->create();
        foreach ($collection as $employee) {
            // echo $employee->getId();
            // die;
            // $imageName = $employee->getImage();
            if ($employee->getId() && $employee->getData('image')) {
                $mediaUrl = $this->storeManager->getStore()->getBaseUrl(
                    \Magento\Framework\UrlInterface::URL_TYPE_MEDIA
                );
                $imageUrl = $mediaUrl  . $employee->getData('image');
                $employee->setData('image', $imageUrl);
            }
        }
        return $collection->getItems();
    }

    // public function getList()
    // {
    //     $collection = $this->collectionFactory->create();
    //     // Ensure image attributes are loaded in the collection
    //     // $collection->addAttributeToSelect(['name', 'image', 'small_image', 'thumbnail']);


    //     $mediaUrl = $this->storeManager->getStore()->getBaseUrl(UrlInterface::URL_TYPE_MEDIA);

    //     foreach ($collection as $employee) {
    //         $imageName = $employee->getImage();
    //         if ($imageName && $imageName != 'no_selection') {
    //             // Properly construct the full URL
    //             $fullImageUrl = $mediaUrl  . $imageName;
    //             $employee->setData('image', $fullImageUrl);
    //         }
    //     }
    //     return $collection->getItems();
    // }
    public function getSingleList(int $entity_id)
    {
        $collection = $this->collectionFactory->create();
        $collection->addFieldToFilter('entity_id', $entity_id);
        $item = $collection->getFirstItem();


        if ($item->getId() && $item->getData('image')) {
            $mediaUrl = $this->storeManager->getStore()->getBaseUrl(
                \Magento\Framework\UrlInterface::URL_TYPE_MEDIA
            );

            $imageUrl = $mediaUrl  . $item->getData('image');
            // echo "<pre>";
            // print_r($imageUrl);
            // die;
            $item->setData('image', $imageUrl);
        }

        return $item;


        // return $collection->getItems();
    }

    // public function getListSearchCriteria(\Magento\Framework\Api\SearchCriteriaInterface $searchCriteria)
    // {
    //     $collection = $this->collectionFactory->create();
    //     $this->collectionProcessor->process($searchCriteria, $collection);
    //     $searchResults = $this->searchResults->create();
    //     $searchResults->setSearchCriteria($searchCriteria);
    //     // echo "<pre>";
    //     // print_r($searchResults);
    //     // die;
    //     $searchResults->setItems($collection->getItems());
    //     // $searchResults->setData($collection->getData());
    //     $searchResults->setTotalCount($collection->getSize());
    //     return $searchResults;
    // }

    public function deleteRecord(int $entity_id)
    {

        try {
            $model = $this->employeeFactory->create();
            $model->load($entity_id);
            if (!$model->getId()) {
                throw new NoSuchEntityException(__('Record with id "%1" does not exist.', $entity_id));
            }
            $model->delete();
        } catch (\Exception $e) {
            throw new CouldNotDeleteException(__('Could not delete record: %1', $e->getMessage()));
        }
        return "Record with ID $entity_id has been successfully deleted.";
    }
    // public function Save($employees)
    // {
    //     $data = $employees->getData();
    //     // echo "<pre>";
    //     // print_r($data);
    //     // die;
    //     $results = [];
    //     // foreach ($employees as $employeeData) {
    //     $model = $this->employeeFactory->create();
    //     $model->setData($data);
    //     // echo "<pre>";
    //     // print_r($model->setData($data));
    //     // die;
    //     $model->save();
    //     $results[] = ["status" => "success", "id" => $model->getEntity_id()];
    //     // }
    //     return $results;    
    // }

    public function Save($employees)
    {

        $results = [];
        foreach ($employees as $employeeData) {
            try {
                $model = $this->employeeFactory->create();

                $model->setData($employeeData->getData());
                // echo "<pre>";
                // print_r($model->setData($employeeData->getData()));
                // die;
                $model->save();

                $results[] = [
                    "status" => "success",
                    "id" => $model->getId()
                ];
            } catch (\Exception $e) {
                $results[] = [
                    "status" => "error",
                    "message" => $e->getMessage()
                ];
            }
        }
        return $results;
    }

    // public function Save(\Custommodule\Adminemp\Api\Data\EmployeeInterface  $employees)
    // {


    //     try {
    //         $this->resource->save($employees);
    //     } catch (\Exception $e) {
    //         throw new \Magento\Framework\Exception\CouldNotSaveException(__($e->getMessage()));
    //     }
    //     return "Save";
    // }

    public function Update($employees, int $entity_id)
    {
        $data = $employees->getData();

        $results = [];
        $model = $this->employeeFactory->create()->load($entity_id);

        $model->AddData($data);

        $model->save();
        $results[] = ["status" => "success", "id" => $model->getEntityId()];
        return $results;
    }
}
