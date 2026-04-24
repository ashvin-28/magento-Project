<?php

namespace Custommodule\Adminemp\Api;

// use Magento\Framework\Api\SearchCriteriaInterface;
// use Custommodule\Adminemp\Api\Data\EmployeeSearchResultsInterface;

interface EmployeeRepositoryInterface
{
    /**
     * Get all employees
     *  @return \Custommodule\Adminemp\Api\Data\EmployeeInterface[]
     */
    public function getList();

    /**
     * Return a filtered product.
     *
     * @param int $entity_id
     * @return \Custommodule\Adminemp\Api\Data\EmployeeInterface
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getSingleList(int $entity_id);



    // /**
    //  * @param SearchCriteriaInterface $searchCriteria
    //  * @return EmployeeSearchResultsInterface
    //  */
    // public function getListSearchCriteria(SearchCriteriaInterface $searchCriteria);

    /**
     * @param \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
     * @return \Custommodule\Adminemp\Api\Data\EmployeeSearchResultsInterface
     */
    public function getListSearchCriteria(\Magento\Framework\Api\SearchCriteriaInterface $searchCriteria);

    /**
     * Delete employee
     * @param int $entity_id
     * @return string
     * @throws \Magento\Framework\Exception\CouldNotDeleteException
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */

    public function deleteRecord(int $entity_id);


    /**
     * @param  \Custommodule\Adminemp\Api\Data\EmployeeInterface[] $employees
     * @return string[]
     */
    public function Save(array $employees);

    /**
     * @param  \Custommodule\Adminemp\Api\Data\EmployeeInterface $employees
     * @param int $entity_id
     * @return string
     */
    public function Update(\Custommodule\Adminemp\Api\Data\EmployeeInterface $employees, int $entity_id);
}
