<?php
/**
 * @category    Payments
 * @package     Openpay_Codi
 * @copyright   Openpay (http://openpay.mx)
 * @license     http://www.apache.org/licenses/LICENSE-2.0  Apache License Version 2.0
 */

namespace Openpay\Codi\Setup\Patch\Schema;

use Magento\Framework\DB\Adapter\AdapterInterface;
use Magento\Framework\DB\Ddl\Table;
use Magento\Framework\Setup\Patch\SchemaPatchInterface;
use Magento\Framework\Setup\SchemaSetupInterface;

/**
 * Create openpay_customers when Openpay_Cards has not created it already.
 *
 * The table is shared with the other Openpay modules, so it is deliberately not
 * declared in db_schema.xml: Magento drops declared tables when the declaring
 * module is disabled, which would delete the customers saved by those modules.
 */
class CreateOpenpayCustomersTable implements SchemaPatchInterface
{
    /**
     * @var SchemaSetupInterface
     */
    private $schemaSetup;

    /**
     * @param SchemaSetupInterface $schemaSetup
     */
    public function __construct(SchemaSetupInterface $schemaSetup)
    {
        $this->schemaSetup = $schemaSetup;
    }

    /**
     * @inheritDoc
     */
    public function apply()
    {
        $setup = $this->schemaSetup;
        $setup->startSetup();

        if (!$setup->tableExists('openpay_customers')) {
            $tableName = $setup->getTable('openpay_customers');
            // Same definition as Openpay_Cards Setup/InstallSchema
            $table = $setup->getConnection()->newTable($tableName)
                ->addColumn(
                    'openpay_customer_id',
                    Table::TYPE_INTEGER,
                    null,
                    ['identity' => true, 'nullable' => false, 'primary' => true, 'unsigned' => true],
                    'Openpay Customer ID'
                )->addColumn(
                    'customer_id',
                    Table::TYPE_INTEGER,
                    11,
                    ['unsigned' => true, 'nullable' => false],
                    'Customer ID'
                )->addColumn(
                    'openpay_id',
                    Table::TYPE_TEXT,
                    50,
                    ['nullable' => false],
                    'Openpay ID'
                )->addColumn(
                    'cards',
                    Table::TYPE_TEXT,
                    '64k',
                    [],
                    'Card tokens'
                )->addColumn(
                    'created_at',
                    Table::TYPE_TIMESTAMP,
                    null,
                    ['nullable' => false, 'default' => Table::TIMESTAMP_INIT],
                    'Created At'
                )->addColumn(
                    'updated_at',
                    Table::TYPE_TIMESTAMP,
                    null,
                    ['nullable' => false, 'default' => Table::TIMESTAMP_INIT_UPDATE],
                    'Updated At'
                )->addIndex(
                    $setup->getIdxName($tableName, ['customer_id'], AdapterInterface::INDEX_TYPE_INDEX),
                    ['customer_id']
                )->addForeignKey(
                    $setup->getFkName('openpay_customers', 'customer_id', 'customer_entity', 'entity_id'),
                    'customer_id',
                    $setup->getTable('customer_entity'),
                    'entity_id',
                    Table::ACTION_CASCADE
                )->setComment('Openpay Customers Table');
            $setup->getConnection()->createTable($table);
        }

        $setup->endSetup();

        return $this;
    }

    /**
     * @inheritDoc
     */
    public static function getDependencies()
    {
        return [];
    }

    /**
     * @inheritDoc
     */
    public function getAliases()
    {
        return [];
    }
}
