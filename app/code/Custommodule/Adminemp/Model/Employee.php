<?php

namespace Custommodule\Adminemp\Model;

use Custommodule\Adminemp\Api\Data\EmployeeInterface;

class Employee extends \Magento\Framework\Model\AbstractModel implements EmployeeInterface
{
    protected function _construct()
    {
        $this->_init(\Custommodule\Adminemp\Model\ResourceModel\Employee::class);
    }

    /**
     * Get ID
     * @return int|null
     */
    public function getEntity_id()
    {
        return $this->getData(self::ENTITY_ID);
    }

    /**
     * Set ID
     * @param int $entity_id
     * @return $this
     */
    public function setEntity_id($entity_id)
    {
        return $this->setData(self::ENTITY_ID, $entity_id);
    }

    /**
     * Get Name
     * @return string|null
     */
    public function getName()
    {
        return $this->getData(self::NAME);
    }

    /**
     * Set Name
     * @param string $name
     * @return $this
     */
    public function setName($name)
    {
        return $this->setData(self::NAME, $name);
    }

    /**
     * Get Married Status
     * @return bool|null
     */
    public function getMarriedstatus()
    {
        return (bool)$this->getData(self::MARRIEDSTATUS);
    }

    /**
     * Set Married Status
     * @param bool $marriedstatus
     * @return $this
     */
    public function setMarriedstatus($marriedstatus)
    {
        return $this->setData(self::MARRIEDSTATUS, (bool)$marriedstatus);
    }

    /**
     * Get Date of Birth
     * @return string|null
     */
    public function getDob()
    {
        return $this->_getData(self::DOB);
    }

    /**
     * Set Date of Birth
     * @param string $dob
     * @return $this
     */
    public function setDob($dob)
    {
        return $this->setData(self::DOB, $dob);
    }

    /**
     * Get Gender
     * @return string|null
     */
    public function getGender()
    {
        return $this->getData(self::GENDER);
    }

    /**
     * Set Gender
     * @param string $gender
     * @return $this
     */
    public function setGender($gender)
    {
        return $this->setData(self::GENDER, $gender);
    }

    /**
     * Get Department
     * @return string|null
     */
    public function getDepartment()
    {
        return $this->getData(self::DEPARTMENT);
    }

    /**
     * Set Department
     * @param string $department
     * @return $this
     */
    public function setDepartment($department)
    {
        return $this->setData(self::DEPARTMENT, $department);
    }
    /**
     * Get Skills
     * @return string|null
     */
    public function getSkills()
    {
        return $this->getData('skills');
    }

    /**
     * Set Skills
     * @param string $skills
     * @return $this
     */
    public function setSkills($skills)
    {
        return $this->setData('skills', $skills);
    }

    /**
     * Get overview
     * @return string|null
     */
    public function getOverview()
    {
        return $this->getData('overview');
    }

    /**
     * Set Overview
     * @param string $overview
     * @return $this
     */
    public function setOverview($overview)
    {
        return $this->setData('overview', $overview);
    }

    /**
     * @return string|null
     */
    public function getImage()
    {
        return $this->getData('image');
    }
    /**
     * @param string $image
     * @return $this
     */
    public function setImage($image)
    {
        return $this->setData('image', $image);
    }
}
