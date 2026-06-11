<?php
function add($a, $b) {
    return $a + $b;
}
function subtract($a, $b) {
    return $a - $b;
}
function multiply($a, $b) {
    return $a * $b;
}
function divide($a, $b) {
    if ($b == 0) {
        return "Division by zero not allowed";
    }
    return $a / $b;
}
$num1 = 20;
$num2 = 4;
$operation = "*";
switch ($operation) {
    case "+":
        echo "Result: ".add($num1, $num2);
        break;

    case "-":
        echo "Result: ".subtract($num1, $num2);
        break;

    case "*":
       echo "Result: ".multiply($num1, $num2);
        break;

    case "/":
        echo "Result: ".divide($num1, $num2);
        break;

    default:
       echo "Invalid operation";
}
?>