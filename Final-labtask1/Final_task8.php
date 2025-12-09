<?php
$data_2d = array(
    array(1, 2, 3),
    array('A', 'B', 'C'),
    array(1, 'D', 'E', 'F')
);

echo "2D Array and Shape Printing \n";
echo "Array declared: \n";
print_r($data_2d);

echo "\n shape 1 (123, 12, 1) \n";
$row_index = 0;
$row = $data_2d[$row_index];

for ($i = count($row); $i >= 1; $i--) {
    for ($j = 0; $j < $i; $j++) {
        echo $row[$j];
    }
    echo "\n";
}

echo "\n Shape 2 (A, BC, DEF) \n";

echo $data_2d[1][0] . "\n";
echo $data_2d[1][1] . $data_2d[1][2] . "\n";
echo $data_2d[2][1] . $data_2d[2][2] . $data_2d[2][3] . "\n";
?>