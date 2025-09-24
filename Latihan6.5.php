<?php

echo "nama kamu siapa: ";
$input_nama = fopen("php://stdin", "r");
$nama = trim(fgets($input_nama));

echo "hello, $nama. apa kabar hari ini?";

?>