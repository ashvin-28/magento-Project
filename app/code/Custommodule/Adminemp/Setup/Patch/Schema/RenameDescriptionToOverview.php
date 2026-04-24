<?php

namespace Custommodule\Adminemp\Setup\Patch\Schema;

use Magento\Framework\Setup\Patch\SchemaPatchInterface;
use Magento\Framework\Setup\SchemaSetupInterface;

class RenameDescriptionToOverview implements SchemaPatchInterface
{
    private $schemaSetup;

    public function __construct(SchemaSetupInterface $schemaSetup)
    {
        $this->schemaSetup = $schemaSetup;
    }

    public function apply()
    {
        $this->schemaSetup->startSetup();
        $connection = $this->schemaSetup->getConnection();
        $table = $this->schemaSetup->getTable('adminemp_employee');

        if ($connection->tableColumnExists($table, 'description')) {
            $connection->changeColumn(
                $table,
                'description',
                'overview',
                [
                    'type' => \Magento\Framework\DB\Ddl\Table::TYPE_TEXT,
                    'length' => 1024,
                    'nullable' => true,
                    'comment' => 'Overview'
                ]
            );
        }

        $this->schemaSetup->endSetup();
    }

    public static function getDependencies()
    {
        return [];
    }

    public function getAliases()
    {
        return [];
    }
}