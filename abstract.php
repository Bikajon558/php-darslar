<?php
abstract class Animal {
    public function eat():string{
        return "Hayvon ovqat yemoqda.<br>";
    }
    abstract public function sound();
}
class Dog extends Animal {
    public function sound(): string {
        RETURN "Wow wow!<br>";
    }

}
$dog = new Dog();
echo $dog->eat();
echo $dog->sound();
?>