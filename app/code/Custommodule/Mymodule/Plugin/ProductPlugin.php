<?php
namespace Custommodule\Mymodule\Plugin;

class ProductPlugin
{
    public function afterGetName(
        \Magento\Catalog\Model\Product $subject,
        $result
    ) {
        if (strpos($result, 'Custom') === false) {
        return $result . " - Custom";
    }
    return $result;
    }
   public function beforeSetData($subject, $key, $value = null)
{
   if ($key === 'name' && strpos($value, 'Modified') === false) {
        $value = "Modified " . $value;
    }
    return [$key, $value];
}  
 public function aroundGetPrice(
        \Magento\Catalog\Model\Product $subject,
        callable $proceed
    ) {
        // STEP 1: original price lo
        $price = $proceed();

        // STEP 2: condition apply karo
        // if ($price < 50) {
        //     $price += 10; // low price → increase
        // } elseif ($price > 1000) {
        //     $price -= 100; // high price → discount
        // }

        // STEP 3: return final price
        return $price;
    } 
}