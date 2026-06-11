<?php
function isPalindrome($num) {
    $original = $num;
    $reverse = 0;

    while ($num > 0) {
        $digit = $num % 10;
        $reverse = ($reverse * 10) + $digit;
        $num = (int)($num / 10);
    }

    if ($original === $reverse) {
        echo "$original is a Palindrome number.<br>";
    } else {
        echo "$original is NOT a Palindrome number.<br>";
    }
}

function isArmstrong($num) {
    $original = $num;
    $sum = 0;
    $digits = strlen((string)$num);

    while ($num > 0) {
        $digit = $num % 10;
        $sum += pow($digit, $digits);
        $num = (int)($num / 10);
    }

    if ($original === $sum) {
        echo "$original is an Armstrong number.";
    } else {
        echo "$original is NOT an Armstrong number.";
    }
}
$number = 153;
isPalindrome($number);
isArmstrong($number);
?>