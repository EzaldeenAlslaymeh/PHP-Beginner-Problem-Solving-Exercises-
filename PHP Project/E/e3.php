<?php

$str = "ezaldeen moh";


$reversed = "";

for ($i = strlen($str) - 1; $i >= 0; $i--) {
    $reversed .= $str[$i];
}
echo "$reversed";




?>