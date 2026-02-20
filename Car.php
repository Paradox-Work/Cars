<?php
require_once 'Tire.php';

class Car {

    private array $tires;

    public function __construct(
        
        public $color,
        public $brand,
        private $releaseYear,
        private $propulsionType
    )
    {
          $this->tires = [];
        for ($i = 0; $i < 4; $i++) {
            $this->tires[] = new Tire("R15", 2.2);
    }
    }

    public function move() {
    }

    
    public function makeNoise() {
        
        return  $this->color. " "."Beep, beep!"; 
    }
     public function pressure() {

     for($i=0; $i < 4; $i++) {
        echo "Tire pressure: " . $this->tires[$i]->pressure . " PSI and size: " . $this->tires[$i]->size . "<br>";
        }   
     }
};
    
         
