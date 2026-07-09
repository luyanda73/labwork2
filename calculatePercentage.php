<?php
// Function: calculatePercentage()

function calculatePercentage($m1, $m2, $m3, $m4, $m5) {
    $total = $m1 + $m2 + $m3 + $m4 + $m5;
    $percentage = $total / 5;
    return $percentage;
}

$percent = calculatePercentage(70, 80, 75, 65, 85);

echo "Percentage: " . $percent . "%";
?>