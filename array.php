<?php
// Menyimpan 5 nilai angka ke dalam array
$nilai = array(10, 20, 30, 40, 50);

// Menampilkan seluruh isi array
echo "Isi array: ";
print_r($nilai);
echo "<br>";

// Menghitung total nilai
$total = array_sum($nilai);
echo "Total nilai: " . $total . "<br>";

// Menghitung rata-rata nilai
$rata_rata = $total / count($nilai);
echo "Rata-rata nilai: " . $rata_rata . "<br>";
?>
