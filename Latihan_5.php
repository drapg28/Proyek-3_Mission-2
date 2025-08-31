<?php
echo "<h2>Race Start Countdown</h2>";

$hitungan = 3;

while ($hitungan >= 1) {
    echo "T-" . $hitungan . "<br>";
    $hitungan = $hitungan - 1;
}

echo "<strong>GO!</strong>";
?>