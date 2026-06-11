
<?php
// Array of student records
$students = [
    ["RollNo" => 1, "Name" => "Arjun", "Marks" => 85],
    ["RollNo" => 2, "Name" => "Priya", "Marks" => 92],
    ["RollNo" => 3, "Name" => "Rahul", "Marks" => 78],
    ["RollNo" => 4, "Name" => "Sneha", "Marks" => 88],
    ["RollNo" => 5, "Name" => "Kiran", "Marks" => 95]
];

// File to store records
$file = "students.txt";

// Write records to file
$handle = fopen($file, "w");
if ($handle) {
    foreach ($students as $student) {
        $line = $student["RollNo"] . ", " . $student["Name"] . ", " . $student["Marks"] . "\n";
        fwrite($handle, $line);
    }
    fclose($handle);
}

// Read records back from file
$records = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES;

// Display in browser as HTML table
echo "<h2>Student Records</h2>";
echo "<table border='1' cellpadding='8' cellspacing='0'>";
echo "<tr><th>Roll No</th><th>Name</th><th>Marks</th></tr>";
foreach ($records as $record) {
    list($roll, $name, $marks) = explode(", ", $record);
    echo"<tr>";
    echo "<td>$roll</td>";
    echo "<td>$name</td>";
    echo "<td>$marks</td>";
    echo "</tr>";
echo "</table>"
}
// 3. Display the entire contents of the file on the browser
echo "<h3>Entire File Content:</h3>";
echo "<pre>";
echo file_get_contents($filename);
echo "</pre>";

// 4. Display the file content line by line and demonstrate reading step-by-step
echo "<h3>Reading File Line by Line:</h3>";
$file = fopen($filename, "r") or die("Unable to open file!");
while (!feof($file)) {
    $line = fgets($file);
    +
    if ($line){
        echo $line . "<br>";
    }
}
fclose($file);


