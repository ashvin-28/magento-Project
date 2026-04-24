<?php

namespace Custommodule\LabelGrid\Model\Config\Source;

use Magento\Eav\Model\Entity\Attribute\Source\AbstractSource;
use Magento\Framework\App\ResourceConnection;

class ProductLabels extends AbstractSource
{
    protected $resource;
    public function __construct(ResourceConnection $resource)
    {
        $this->resource = $resource;
    }

    // public function getAllOptions()
    // {
    //     if (!$this->_options) {
    //         $connection = $this->resource->getConnection();
    //         $tableName = $this->resource->getTableName('labels');
    //         $data = $connection->fetchAll("SELECT label_id, Name, color, position FROM " . $tableName);

    //         foreach ($data as $row) {
    //             $this->_options[] = [
    //                 'label' => __($row['Name']),
    //                 'value' => $row['label_id'],
    //                 'color' => $row['color'],
    //                 'position' => $row['position']
    //             ];
    //         }
    //     }

    //     return $this->_options;
    // }


public function getAllOptions()
{
    if ($this->_options === null) {
        $this->_options = [];
        $connection = $this->resource->getConnection();
        $tableName = $this->resource->getTableName('labels');
        $data = $connection->fetchAll("SELECT label_id, Name, color, position FROM " . $tableName);
        foreach ($data as $row) {
            $this->_options[] = [
                'label' => __($row['Name']),
                'value' => $row['label_id'],
                'color' => $row['color'],
                'position' => $row['position']
            ];
        }
    }
    return $this->_options;
}
    public function getOptionData($value)
    {
        $options = $this->getAllOptions();

        foreach ($options as $option) {
            if ($option['value'] == $value) {

                return $option;
            }
        }
        return false;
        // Re-query if extra fields like color/position aren't in getAllOptions
        // $connection = $this->resource->getConnection();
        // $tableName = $this->resource->getTableName('labels');
        // return $connection->fetchRow(
        //     $connection->select()->from($tableName)->where('label_id = ?', $value)
        // );
    }
}
