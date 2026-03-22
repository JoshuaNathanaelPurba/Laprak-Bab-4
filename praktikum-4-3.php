<?php
//Membuat class Mahasiswa
class Mahasiswa{
    public $nim;
    public $nama;
    public $prodi;

    //Membuat method
    function kuliah(){
        return $this->nama . " sedang mengikuti kuliah.<br>";
    }

    function ujian(){
        return $this->nama . " sedang mengikuti ujian.<br>";
    }

    function praktikum(){
        return $this->nama . " sedang mengikuti praktikum.<br>";
    }
}

//Membuat 2 objek mahasiswa
$mhs1 = new Mahasiswa();
$mhs1->nim = "123456";
$mhs1->nama = "Andi";
$mhs1->prodi = "Teknik Informatika";

$mhs2 = new Mahasiswa();
$mhs2->nim = "654321";
$mhs2->nama = "Budi";
$mhs2->prodi = "Sistem Informasi";

//Memanggil method pada objek
echo "Mahasiswa 1: <br>";
echo $mhs1->kuliah();
echo $mhs1->ujian();
echo $mhs1->praktikum();

echo "<br>Mahasiswa 2: <br>";
echo $mhs2->kuliah();
echo $mhs2->ujian();
echo $mhs2->praktikum();
?>