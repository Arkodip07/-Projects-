<?php
$str = "Hello World";

// Basic functions
echo "Length: " . strlen($str) . "\n";
echo "Word Count: " . str_word_count($str) . "\n";
echo "Reverse: " . strrev($str) . "\n";

// Searching and replacing
echo "Position of 'World': " . strpos($str, "World") . "\n";
echo "Replace: " . str_replace("World", "PHP", $str) . "\n";

// Case conversion
echo "Lowercase: " . strtolower($str) . "\n";
echo "Uppercase: " . strtoupper($str) . "\n";

// Substring
echo "Substring (0-5): " . substr($str, 0, 5) . "\n";

// Array conversion
$arr = explode(" ", $str);
print_r($arr);
echo implode("-", $arr) . "\n";
?>