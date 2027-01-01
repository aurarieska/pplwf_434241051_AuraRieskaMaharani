<?php
include_once("demo/hewan.php");

$garong = new Kucing("Garong", 50, 0);

if ($garong->makan(20)) {
    echo "Garong maem sebanyak 20 kalori.\n";
} else {
    echo "Garong kenyang.\n";
}

$garong->lari(10);   // method warisan dari Hewan
$garong->lompat(5);  // method milik Kucing
echo "Tingkat lapar Garong: " . $garong->get_tingkat_lapar() . PHP_EOL;

$garong->bersuara(); // method hasil overriding

// $garong->tingkat_lapar; -> tidak dapat diakses: private pada class Hewan
