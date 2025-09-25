<?php

$str = "ezaldeen moh";


$vowels = 0;
$str = strtolower($str);

for ($i = 0; $i < strlen($str); $i++) {
    if ($str[$i] == 'a' || $str[$i] == 'e' || $str[$i] == 'i' || $str[$i] == 'o' || $str[$i] == 'u') {
        $vowels++;
    }
}
echo "Number of vowels: $vowels";




?>