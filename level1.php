<?php
$buku = 5000 * 4;
$pulpen = 3000 * 3;
$penggaris = 4000 * 2;

$subtotal = $buku + $pulpen + $penggaris;

$diskon = 0;

if ($subtotal >= 30000) {
    $diskon = $subtotal * 0.10;
}

$totalBayar = $subtotal - $diskon;

echo "Subtotal: " . $subtotal . "<br>";
echo "Diskon: " . $diskon . "<br>";
echo "Total bayar: " . $totalBayar . "<br>";

?>