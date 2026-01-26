<?php
class Car {
    public $model;
    public $color;
    public $proberg;
    public function drive(): void{
        echo "Mashina harakatlanyapti";
    }
}
    $bmw = new Car();
    $bmw->model = "Bmw X7";
    $bmw->color = "pink";
    $bmw->proberg = 0;
    print_r($bmw);
    echo "<br>";
    var_dump($bmw);
    echo "<br>";
    echo "Mashina madeli: ".$bmw->model"

?>