<?php
//Fungsi untuk menjumlahkan dua bilangan
function jumlah($a, $b) {
    return $a + $b;
}

//Memanggil fungsi jumlah sebanyak 2 kali dengan nilai yang berbeda
echo "Hasil penjumlahan 5 + 10 adalah: " . jumlah(5, 10) . "<br>";
echo "Hasil penjumlahan 7 + 3 adalah: " . jumlah(7, 3) . "<br>";

//Fungsi untuk menghitung panjang string
function hitungPanjangString($str) {
    return strlen($str);
}

//Memanggil funngsi hitungPanjangString sebanyak 2 kali dengan nilai yang berbeda
echo "Panjang string 'Hello' adalah: " . hitungPanjangString("Hello") . "<br>";
echo "Panjang string 'Pemrograman PHP' adalah: " . hitungPanjangString("Pemrograman PHP") . "<br>";
?>