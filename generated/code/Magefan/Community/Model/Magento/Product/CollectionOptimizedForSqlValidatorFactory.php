<?php
namespace Magefan\Community\Model\Magento\Product;

/**
 * Factory class for @see \Magefan\Community\Model\Magento\Product\CollectionOptimizedForSqlValidator
 */
class CollectionOptimizedForSqlValidatorFactory
{
    /**
     * Object Manager instance
     *
     * @var \Magento\Framework\ObjectManagerInterface
     */
    protected $_objectManager = null;

    /**
     * Instance name to create
     *
     * @var string
     */
    protected $_instanceName = null;

    /**
     * Factory constructor
     *
     * @param \Magento\Framework\ObjectManagerInterface $objectManager
     * @param string $instanceName
     */
    public function __construct(\Magento\Framework\ObjectManagerInterface $objectManager, $instanceName = '\\Magefan\\Community\\Model\\Magento\\Product\\CollectionOptimizedForSqlValidator')
    {
        $this->_objectManager = $objectManager;
        $this->_instanceName = $instanceName;
    }

    /**
     * Create class instance with specified parameters
     *
     * @param array $data
     * @return \Magefan\Community\Model\Magento\Product\CollectionOptimizedForSqlValidator
     */
    public function create(array $data = [])
    {
        return $this->_objectManager->create($this->_instanceName, $data);
    }
}
