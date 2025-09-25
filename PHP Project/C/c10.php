<?php

$num = 32487;
$temp = $num;
$Sum = 0;
while ($temp > 0) {
    $Sum += $temp % 10;
    $temp = floor($temp / 10);
}
echo "$Sum";

?>