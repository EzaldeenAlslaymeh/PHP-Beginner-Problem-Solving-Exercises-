<?php

$num = 9526;
$temp = $num;
$len = 0;
while ($temp > 0) {
    $temp = floor($temp / 10);
    $len++;
}
echo "$len";


?>