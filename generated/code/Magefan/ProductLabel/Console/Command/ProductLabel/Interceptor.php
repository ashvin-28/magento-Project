<?php
namespace Magefan\ProductLabel\Console\Command\ProductLabel;

/**
 * Interceptor class for @see \Magefan\ProductLabel\Console\Command\ProductLabel
 */
class Interceptor extends \Magefan\ProductLabel\Console\Command\ProductLabel implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magefan\ProductLabel\Model\ProductLabelAction $productLabelAction, \Magefan\ProductLabel\Model\Config $config, \Magento\Framework\Escaper $escaper, \Magento\Framework\App\State $state, $name = null)
    {
        $this->___init();
        parent::__construct($productLabelAction, $config, $escaper, $state, $name);
    }

    /**
     * {@inheritdoc}
     */
    public function run(\Symfony\Component\Console\Input\InputInterface $input, \Symfony\Component\Console\Output\OutputInterface $output): int
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'run');
        return $pluginInfo ? $this->___callPlugins('run', func_get_args(), $pluginInfo) : parent::run($input, $output);
    }
}
