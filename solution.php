<?php

class Car{
    public $number;
    public $brand;
    public $color;
    
    public function _construct($num, $brand, $color) {
        $this->number = $num;
        $this->brand = $brand;
        $this->color = $color;
        echo "Creating car: $this->brand<br>";
    }

    public function display() {
        echo "Car $this->number:<br>brand: $this->brand<br>color: $this->color<br>";
    }
    
    public function _destruct() {
        echo "Destroying car: $this->brand<br>";
    }
}

$car1 = new Car();
$car1->number = 1;
$car1->brand = "Toyota";
$car1->color = "Black";

$car2 = new Car();
$car2->number = 2;
$car2->brand = "Marcedes";
$car2->color = "Grey";

$car1->display();
echo "<hr>";
$car2->display();

?>