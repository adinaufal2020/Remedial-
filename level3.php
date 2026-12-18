<?php
$siswa = [
    "Raka" => [88, 76, 92],
    "Sinta" => [65, 70, 60],
    "Fajar" => [95, 90, 98],
    "Maya" => [72, 68, 80]
];

function hitungRata($nilai) {
    return array_sum($nilai) / count($nilai);
}

function tentukanGrade($rata) {
    if ($rata >= 85) {
        return "A";
    } elseif ($rata >= 75) {
        return "B";
    } else {
        return "C";
    }
}

$totalRata = 0;
$nilaiTertinggi = 0;
$siswaTertinggi = "";

foreach ($siswa as $nama => $nilai) {

    $rata = hitungRata($nilai);
    $grade = tentukanGrade($rata);

    if ($rata >= 75) {
        $status = "Lulus<br>";
    } else {
        $status = "Belum Lulus<br>";
    }

    echo "$nama | ";
    echo number_format($rata, 2) . " | ";
    echo "$grade | $status";

    $totalRata += $rata;

    if ($rata > $nilaiTertinggi) {
        $nilaiTertinggi = $rata;
        $siswaTertinggi = $nama;
    }
}

$rataKelas = $totalRata / count($siswa);

echo "Rata-rata kelas: " . number_format($rataKelas, 2) . "<br>";
echo "Tertinggi: $siswaTertinggi (" .
     number_format($nilaiTertinggi, 2) . ")";

?>