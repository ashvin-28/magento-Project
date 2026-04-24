<?php
namespace Custommodule\Adminemp\Controller\Adminhtml\Export\GridToXml;

/**
 * Interceptor class for @see \Custommodule\Adminemp\Controller\Adminhtml\Export\GridToXml
 */
class Interceptor extends \Custommodule\Adminemp\Controller\Adminhtml\Export\GridToXml implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Backend\App\Action\Context $context, \Magento\Framework\App\Response\Http\FileFactory $fileFactory, \Custommodule\Adminemp\Model\ResourceModel\Employee\CollectionFactory $collectionFactory)
    {
        $this->___init();
        parent::__construct($context, $fileFactory, $collectionFactory);
    }

    /**
     * {@inheritdoc}
     */
    public function execute()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'execute');
        return $pluginInfo ? $this->___callPlugins('execute', func_get_args(), $pluginInfo) : parent::execute();
    }

    /**
     * {@inheritdoc}
     */
    public function dispatch(\Magento\Framework\App\RequestInterface $request)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'dispatch');
        return $pluginInfo ? $this->___callPlugins('dispatch', func_get_args(), $pluginInfo) : parent::dispatch($request);
    }
}
