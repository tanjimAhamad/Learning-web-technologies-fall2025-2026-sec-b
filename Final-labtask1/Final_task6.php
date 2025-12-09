<?php
$data_array = array(10, 20, 35, 40, 55, 60, 75, 80);
$search_element = 55;
$found = false;

echo "Array Search \n";
echo "Array: [" . implode(', ', $data_array) . "] \n";
echo "Searching for: $search_element \n";

foreach ($data_array as $element) {
    if ($element == $search_element) {
        $found = true;
        break;
    }
}

if ($found) {
    echo "Element $search_element was found in the array. \n";
} else {
    echo "Element $search_element was not found in the array. \n";
}
?>