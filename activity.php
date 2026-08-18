<?php

$averageGrade_Embang = 85.5;


$remarks_Embang = "";
$letterGrade_Embang = "";

if ($averageGrade_Embang>= 74.5) {
    $remarks_Embang = "Passed";
} else {
    $remarks_Embang = "Failed";
}

if ($averageGrade_Embang >= 90 && $averageGrade_Embang <= 100) {
    $letterGrade_Embang = "A";
} elseif ($averageGrade_Embang >= 80 && $averageGrade_Embang < 90) {
    $letterGrade_Embang = "B";
} elseif ($averageGrade_Embang >= 70 && $averageGrade_Embang < 80) {
    $letterGrade_Embang = "C";
} elseif ($averageGrade_Embang >= 60 && $averageGrade_Embang < 70) {
    $letterGrade_Embang = "D";
} elseif ($averageGrade_Embang >= 0 && $averageGrade_Embang < 60) {
    $letterGrade_Embang = "F";
} else {
    $letterGrade_Embang = "Invalid Grade";
}

echo "Average Grade: " . $averageGrade_Embang . "<br>";
echo "Remarks: " . $remarks_Embang . "<br>";
echo "Letter Grade: " . $letterGrade_Embang . "<br>";

?>