<?php
namespace Magefan\ProductLabel\Controller\Adminhtml\Rule\Apply;

/**
 * Interceptor class for @see \Magefan\ProductLabel\Controller\Adminhtml\Rule\Apply
 */
class Interceptor extends \Magefan\ProductLabel\Controller\Adminhtml\Rule\Apply implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Backend\App\Action\Context $context, \Magefan\ProductLabel\Model\ProductLabelAction $productLabelAction, \Magefan\ProductLabel\Api\RuleCollectionInterfaceFactory $ruleCollectionFactory, \Magefan\ProductLabel\Model\Config $config)
    {
        $this->___init();
        parent::__construct($context, $productLabelAction, $ruleCollectionFactory, $config);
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
