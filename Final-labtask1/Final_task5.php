<?php
echo "Odd Numbers between 10 and 100 \n";
echo "List of Odd Numbers: \n";

for ($i = 10; $i <= 100; $i++) {
    if ($i % 2 != 0) {
        echo "$i \n";
    }
}
?>