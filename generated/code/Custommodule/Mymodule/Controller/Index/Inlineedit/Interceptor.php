<?php
namespace Custommodule\Mymodule\Controller\Index\Inlineedit;

/**
 * Interceptor class for @see \Custommodule\Mymodule\Controller\Index\Inlineedit
 */
class Interceptor extends \Custommodule\Mymodule\Controller\Index\Inlineedit implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Framework\App\Action\Context $context, \Custommodule\Mymodule\Model\EmployeeFactory $employeeFactory, \Custommodule\Mymodule\Model\ResourceModel\Employee $employeeResource)
    {
        $this->___init();
        parent::__construct($context, $employeeFactory, $employeeResource);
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
