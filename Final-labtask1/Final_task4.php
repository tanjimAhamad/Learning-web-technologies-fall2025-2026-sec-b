<?php
$num1 = 45;
$num2 = 78;
$num3 = 12;

echo "Largest of Three Numbers \n";
echo "Numbers: $num1, $num2, $num3 \n";

if ($num1 >= $num2 && $num1 >= $num3) {
    $largest = $num1;
} elseif ($num2 >= $num1 && $num2 >= $num3) {
    $largest = $num2;
} else {
    $largest = $num3;
}

echo "The largest number is: $largest \n";
?>