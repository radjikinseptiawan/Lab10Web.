<?php

class Mobil{
    private $warna;
    private $merk;
    private $harga;

    public function __construct(){
        $this->warna = "Biru";
        $this->merk = "BMW";
        $this->harga = "1000000000";
    }

    public function gantiWarna($warnaBaru){
        $this->warna = $warnaBaru;
    }

    public function tampilWarna(){
        echo "Warna Mobil : " . $this->warna;
    }
}

$a = new Mobil();
$b = new Mobil();

echo "<b>Mobil pertama</b> \n";
$a->tampilWarna();
echo "<br>Mobil pertama ganti warna</br> \n";
$a->gantiWarna("Merah");
$a->tampilWarna();

echo "<b>Mobil kedua</b> \n";
$b->tampilWarna();
echo "<br>Mobil kedua ganti warna</br> \n";
$b->gantiWarna("Hijau");
$b->tampilWarna();
?>