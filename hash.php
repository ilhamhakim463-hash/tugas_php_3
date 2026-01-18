<?php
// Hash Table menggunakan associative array untuk menyimpan NIM dan Nama Mahasantri
$hashTable = array();

// Menyimpan data NIM dan Nama Mahasantri
$hashTable['12345'] = 'Ahmad';
$hashTable['67890'] = 'Budi';
$hashTable['11111'] = 'Cici';

// Menampilkan seluruh data
echo "Seluruh data Hash Table:<br>";
foreach ($hashTable as $nim => $nama) {
    echo "NIM: " . $nim . ", Nama: " . $nama . "<br>";
}
?>
