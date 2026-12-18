<?php
$nilai = [78, 55, 90, 64, 82, 47];
$kkm = 75;

$lulus = 0;
$belumLulus = 0;
$totalNilai = 0;

foreach ($nilai as $n) {

    if ($n >= $kkm) {
        echo "$n - Lulus<br>";
        $lulus++;
    } else {
        echo "$n - Belum Lulus<br>";
        $belumLulus++;
    }

    $totalNilai += $n;
}

$rataRata = $totalNilai / count($nilai);

echo "Lulus: " . $lulus . ",Belum lulus: " . $belumLulus . "<br>";
echo "Rata-rata: " . number_format($rataRata, 2) . "<br>";

?>