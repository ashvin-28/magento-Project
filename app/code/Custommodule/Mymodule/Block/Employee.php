<?php
namespace Custommodule\Mymodule\Block;
use Custommodule\Mymodule\Model\ResourceModel\Employee\Collection;
use Magento\Framework\View\Element\Template;

class Employee extends Template
{
   // /**
   //   * @var Collection
   //   */
   //  private $collection;

   //  /**
   //   * Hello constructor.
   //   * @param Template\Context $context
   //   * @param Collection $collection
   //   * @param array $data
   //   */
   //  public function __construct(
   //      Template\Context $context,
   //      Collection $collection,
   //      array $data = []
   //  )

   //  {
   //      parent::__construct($context, $data);
   //      $this->collection = $collection;

   //  }

   //  public function getAllEmployee() {
   //      return $this->collection;
   //  }
    
    public function getAddPostUrl() {
    //    return "hello";
       return $this->getUrl('mymodule/index/save');
    }
  
}