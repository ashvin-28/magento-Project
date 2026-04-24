<?php
namespace Magefan\ProductLabel\Block\Adminhtml\Rule\Edit\Conditions;

/**
 * Interceptor class for @see \Magefan\ProductLabel\Block\Adminhtml\Rule\Edit\Conditions
 */
class Interceptor extends \Magefan\ProductLabel\Block\Adminhtml\Rule\Edit\Conditions implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Backend\Block\Template\Context $context, \Magento\Framework\Registry $registry, \Magento\Framework\Data\FormFactory $formFactory, \Magento\Rule\Block\Conditions $conditions, \Magento\Backend\Block\Widget\Form\Renderer\Fieldset $rendererFieldset, \Magento\CatalogRule\Model\RuleFactory $ruleFactory, array $data = [])
    {
        $this->___init();
        parent::__construct($context, $registry, $formFactory, $conditions, $rendererFieldset, $ruleFactory, $data);
    }

    /**
     * {@inheritdoc}
     */
    public function getForm()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getForm');
        return $pluginInfo ? $this->___callPlugins('getForm', func_get_args(), $pluginInfo) : parent::getForm();
    }
}
