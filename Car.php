<?php
require_once 'Tire.php';

class Car {

    public function __construct(
        
        public $color,
        public $brand,
        private $releaseYear,
        private $propulsionType
    )
    {}

    public function move() {
    }

    
    public function makeNoise() {
        
        return  $this->color. " "."Beep, beep!"; 
    }
};
    
         
