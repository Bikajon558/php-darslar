<?php
class Telefon {
    public $nomi;

    public $nomeri;

    public $rangi;

    public $hajmi;

    public $qampanyasi;

    public function TelefonQoshish($nomi, $nomeri, $rangi, $hajmi, $qampanyasi): void {

        $this->nomi = $nomi;

        $this->nomeri = $nomeri;

        $this->rangi = $rangi;
        
        $this->hajmi = $hajmi;

        $this->qampanyasi = $qampanyasi;
}
}
$iphone = new Telefon();
$iphone->nomi = "Iphone 13 Pro Max";
$iphone->nomeri = "97-456-7890";
$iphone->rangi = "Silver";
$iphone->hajmi = "256GB";
$iphone->qampanyasi = "Aple Inc.";
var_dump($iphone);
?>