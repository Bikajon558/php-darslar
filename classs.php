<?php
class Car {
    private $model;

    protected $yili;
    
    public function __conastruct($model,$Yili){
        $this->model = $model;
        $this->yili = $yili;
    }
    public function __destruct(){
        echo "Bu dastructor funksiyasi";
    }
    public function getMadel(){
        return $this->model;
    }
}
$onix = new Car("Onix", 2024);
echo $onix->getModel()."<br>";

   class Ecar extends Car {

   public $color;
   public function info():string {

         return "Bu benzinda yuradigan avtomobil!<br>";
   }
            
 }  
 $ecar = new Ecar("BYD");
 echo $ecar->getModel();
 echo $ecar->info();


