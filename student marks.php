<?php

$marks = array(95, 82, 67, 45, 30);

echo "Marks using For loop:<br>";
for ($i = 0; $i < 5; $i++) {
    echo $marks[$i] . "<br>";
}

echo "<br>Total using While loop:<br>";
$i = 0;
$total = 0;

while ($i < 5) {
    $total += $marks[$i];
    $i++;
}
echo "Total = $total<br>";

echo "<br>Passed Students using Dowhile :<br>";
$i = 0;
$pass = 0;

do {
    if ($marks[$i] >= 40) {
        $pass++;
    }
    $i++;
} while ($i < 5);

echo "Passed = $pass<br>";

echo "<br>Grades using Foreach:<br>";

foreach ($marks as $m) {
    if ($m >= 90) $grade = "A";
    elseif ($m >= 75) $grade = "B";
    elseif ($m >= 60) $grade = "C";
    elseif ($m >= 40) $grade = "D";
    else $grade = "Fail";

    echo "Marks: $m = Grade: $grade<br>";
}

?>