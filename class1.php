<?php
class Mahsulotlar {
    public $nomi;

    public $kirim_narxi;

    public $sotuv_narxi;

    public $birligi;

    public function MahsulotQoshish($nomi,$kirim_narxi): void {
        $this->nomi = $nomi;
        $this->kirim_narxi = $kirim_narxi;
    }
}

$snikers = new Mahsulotlar();

$snikers->nomi = "Snikers";
$snikers->kirim_narxi = 8000;
$snikers->sotuv_narxi = 10000;
var_dump($snikers);

// Method - Funksiya
public function __construct($nomi, $kirim_narxi, $sotuv_narxi, $birliklari) {


}

?>