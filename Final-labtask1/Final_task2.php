<?php
$amount = 1000;
$vat_rate = 0.15;

$vat = $amount * $vat_rate;

echo "VAT Calculation \n";
echo "Original Amount: $amount \n";
echo "VAT Rate: " . ($vat_rate * 100) . "% \n";
echo "Value Added Tax (VAT): $vat \n";
?>