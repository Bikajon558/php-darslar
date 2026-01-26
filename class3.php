<?php
class Car {
    private $madel;
    private $color;
    private $proberg;
    public function __construct($color, $proberg) {
        $this->color = $color;
        $this->proberg = $proberg;
    }
    public function __destruct() {
        echo "Object o'chirildi";
    }
    public function setMadel($model): void {
        $this->model = $model;
    }
    public function drive(): void {
        echo "Mashina yurmoqda...<br>";
    }
 }
    $bmw = new Car("Black", 0);
    $bmw->setMadel("Bmw");
    $bmw->color = "Red";
    echo $bmw->getModel()."<br>";
    echo "Rangi: ".$bmw->color."<br>";
    $bmw->drive();
    echo "<br>";
    var_dump($bmw);




?>