<?php

class Car{
    public $number;
    public $brand;
    public $color;
    
    public function _construct($num, $brand, $color) {
        $this->number = $num;
        $this->brand = $brand;
        $this->color = $color;
        echo "Creating car: $this->brand";
    }

    public function display() {
        echo "Car $this->number:<br>brand: $this->brand<br>color: $this->color<br>";
    }
    
    public function _destruct() {
        echo "Destroying car: $this->brand";
    }
}

?>