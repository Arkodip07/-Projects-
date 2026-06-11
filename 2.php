<?php
// Indexed array
$numbers = [4, 2, 8, 1];
sort($numbers);
print_r($numbers); // Ascending

rsort($numbers);
print_r($numbers); // Descending

// Associative array
$ages = ["Peter"=>35, "Ben"=>37, "Joe"=>43];
asort($ages);  // Sort by value ascending
print_r($ages);

arsort($ages); // Sort by value descending
print_r($ages);

ksort($ages);  // Sort by key ascending
print_r($ages);

krsort($ages); // Sort by key descending
print_r($ages);

// Custom sort
function cmp($a, $b) {
    return strlen($a) - strlen($b);
}
$words = ["apple", "kiwi", "banana"];
usort($words, "cmp");
print_r($words); // Sorted by string length
?>