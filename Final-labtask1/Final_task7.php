<?php
echo "Shape Printing (Nested Loops) \n";

echo "\nAsterisk Triangle \n";
$rows = 3;
for ($i = 1; $i <= $rows; $i++) {
    for ($j = 1; $j <= $i; $j++) {
        echo "*";
    }
    echo "\n";
}

echo "\nDescending Number Pattern \n";
$rows = 3;
for ($i = $rows; $i >= 1; $i--) {
    for ($j = 1; $j <= $i; $j++) {
        echo $j;
    }
    echo "\n";
}

echo "\nAscending Letter Pattern \n";
$rows = 3;
$start_char_code = ord('A');

for ($i = 1; $i <= $rows; $i++) {
    for ($j = 1; $j <= $i; $j++) {
        echo chr($start_char_code);
        $start_char_code++;
    }
    echo "\n";
}
?>