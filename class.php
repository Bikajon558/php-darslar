<?php
// Class yaratish
class Car {
    public $model;
    public $color;
    public $proberg;
    public function drive(): void{
        echo "Mashina harakatlanyapti";
    }
    }
    // Object yaratish
    $bmw = new Car();
    $bmw->model = "Bmw X5";
    $bmw->color = "Black";
    $bmw->proberg = 0;
    //Object qiymqtlarini olish
    print_r($bmw);
    echo "<br>";
    var_dump($bmw);
    echo "<br>";
    echo "Mashina madeli: ".$bmw->model."<br>";
    echo "Mashina rangi:" .$bmw->color. "<br>";
    ?>