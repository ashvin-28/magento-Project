<?php

namespace Custommodule\Adminemp\Api\Data;

interface EmployeeInterface
{
    /**#@+
     * Constants for keys of data array
     */
    const ENTITY_ID = 'entity_id';
    const NAME        = 'name';
    const MARRIEDSTATUS     = 'marriedstatus';
    const DOB         = 'dob';
    const GENDER      = 'gender';
    const DEPARTMENT  = 'department';
    const SKILLS      = 'skills';
    const OVERVIEW     = 'overview';
    const IMAGE     = 'image';
    /**#@-*/

    /**
     * Get ID
     * @return int|null
     */
    public function getEntityId();

    /**
     * Set ID
     * @param int $entity_id
     * @return $this
     */
    public function setEntityId($entity_id);

    /**
     * Get Name
     * @return string|null
     */
    public function getName();

    /**
     * Set Name
     * @param string $name
     * @return $this
     */
    public function setName($name);

    /**
     * Get Married Status
     * @return bool|null
     */
    public function getMarriedstatus();

    /**
     * Set Married Status
     * @param bool $marriedstatus
     * @return $this
     */
    public function setMarriedstatus($marriedstatus);

    /**
     * Get Date of Birth
     * @return string|null
     */
    public function getDob();

    /**
     * Set Date of Birth
     * @param string $dob
     * @return $this
     */
    public function setDob($dob);

    /**
     * Get Gender
     * @return string|null
     */
    public function getGender();

    /**
     * Set Gender
     * @param string $gender
     * @return $this
     */
    public function setGender($gender);

    /**
     * Get Department
     * @return string|null
     */
    public function getDepartment();

    /**
     * Set Department
     * @param string $department
     * @return $this
     */
    public function setDepartment($department);

    /**
     * Get Skills
     * @return string|null
     */
    public function getSkills();

    /**
     * Set Skills
     * @param string $skills
     * @return $this
     */
    public function setSkills($skills);

    /**
     * Get overview
     * @return string|null
     */
    public function getOverview();

    /**
     * Set Overview
     * @param string $overview
     * @return $this
     */
    public function setOverview($overview);

    /**
     * @return string|null
     */
    public function getImage();

    /**
     * @param string $image
     * @return $this
     */
    public function setImage($image);
}
