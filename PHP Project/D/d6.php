<?php

$numbers = [1,2,3,55,99,75];


$even = 0;
$odd = 0;
foreach ($numbers as $num) {
    if ($num % 2 == 0) {
        $even++;
    } else {
        $odd++;
    }
}
echo "Even: $even, Odd: $odd";



?>