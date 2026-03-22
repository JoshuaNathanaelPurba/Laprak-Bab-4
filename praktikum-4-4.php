<?php
//Membuat indexed array
$prodi =[
    "Teknik Informatika",
    "Teknik Komputer",
    "Ilmu Komputer",
    "Sistem Informasi",
    "Teknologi Informasi",
    "Pendidikan Teknologi Informasi"
];

//Menampilkan indexed array menggunakan foreach
echo "Daftar Program Studi: <br>";
foreach($prodi as $p){
    echo "- " . $p . "<br>";
}
echo "<br>";

//Membuat associative array
$mahasiswa = [
    "nim" => "123456",
    "nama" => "Andi",
    "prodi" => "Teknik Informatika",
    "angkatan" => 2020
];

//Menampilkan associative array menggunakan foreach
echo "Data Mahasiswa: <br>";
foreach($mahasiswa as $key => $value){
    echo $key . ": " . $value . "<br>";
}
?>