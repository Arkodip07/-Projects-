
<!DOCTYPE html>
<html>
<head>
    <title>String Functions in PHP</title>
</head>
<body>

<h2>String Function Application</h2>

<form method="POST">
    Enter a string: 
    <input type="text" name="inputStr" required><br><br>

    Select a function:
    <select name="function">
        <option value="strlen">Length of String (strlen)</option>
        <option value="strrev">Reverse String (strrev)</option>
        <option value="strtoupper">Convert to Uppercase (strtoupper)</option>
        <option value="strtolower">Convert to Lowercase (strtolower)</option>
        <option value="ucwords">Capitalize Words (ucwords)</option>
        <option value="strpos">Find Position (strpos)</option>
        <option value="str_replace">Replace Text (str_replace)</option>
        <option value="trim">Trim Spaces (trim)</option>
    </select>
    <br><br>

    <!-- Extra input needed for strpos and str_replace -->
    Enter search text (for strpos  ): 
    <input type="text" name="search"><br><br>

    Enter replace text (for str_replace only): 
    <input type="text" name="replace"><br><br>

    <input type="submit" value="submit">
</form>

<hr>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $str = $_POST["inputStr"];
    $func = $_POST["function"];
    $search = $_POST["search"];
    $replace = $_POST["replace"];

    echo "<h3>Result:</h3>";

    switch ($func) {
        case "strlen":
            echo "Length of string: " . strlen($str);
            break;

        case "strrev":
            echo "Reversed string: " . strrev($str);
            break;

        case "strtoupper":
            echo "Uppercase: " . strtoupper($str);
            break;

        case "strtolower":
            echo "Lowercase: " . strtolower($str);
            break;

        case "ucwords":
            echo "Capitalized words: " . ucwords($str);
            break;

        case "strpos":
            if ($search == "") {
                echo "Please enter search text for strpos().";
            } else {
                $pos = strpos($str, $search);
                if ($pos === false) {
                    echo "Text '$search' not found.";
                } else {
                    echo "Position of '$search' is: $pos";
                }
            }
            break;

        case "str_replace":
            if ($search == "") {
                echo "Please enter search text for replacement.";
            } else {
                echo "After replacement: " . str_replace($search, $replace, $str);
            }
            break;

        case "trim":
            echo "Trimmed string: '" . trim($str) . "'";
            break;

        default:
            echo "Invalid function selected!";
    }
}
?>

</body>
</html>