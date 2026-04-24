<?php
namespace Custommodule\Mymodule\Plugin;

class PricePlugin
{
    // public function afterFormat(
    //     \Magento\Framework\Pricing\PriceCurrencyInterface $subject,
    //     $result,
    //     $amount,
    //     $includeContainer = true,
    //     $precision = 2,
    //     $scope = null,
    //     $currency = null
    // ) {
    //     // 🔥 Check if already modified
    //     if (strpos($result, '(Custom)') === false) {
    //         return $result . " (Custom)";
    //     }

    //     return $result;
    // }
//     public function beforeFormat($subject, $amount)
// {
//     $amount = $amount + 10;

//     return [$amount];
// }
    public function beforeFormat(
        $subject,
        $amount,
        $includeContainer = true,
        $precision=2
    ) {
        // echo 123;die;
        $precision = 3;

        return [$amount, $includeContainer, $precision];
    }
    //   public function beforeFormatPrecision(
    //     \Magento\Framework\Pricing\PriceCurrencyInterface $subject,
    //     $amount,
    //     $precision = 2,
    //     $scope = null,
    //     $currency = null
    // ) {
    //     echo 123;die;
    //     // 🔥 Change precision
    //     $precision = 3;

    //     return [$amount, $precision, $scope, $currency];
    // }
}