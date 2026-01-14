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
}

?>