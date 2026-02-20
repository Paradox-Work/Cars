<?php
require_once 'Tire.php';
require_once 'ICEngine.php';
require_once 'ElectricMotor.php';

class Car {

    private array $tires;
    public array $propulsionSystem;

    public function __construct(
        
        public $color,
        public $brand,
        private $releaseYear,
        private $propulsionType //ICE or Electric OR Hybrid
    )
    {
          $this->tires = [];
        for ($i = 0; $i < 4; $i++) {
            $this->tires[] = new Tire("R15", 2.2);
    }

            // PART 2: Create engine(s) based on type
        $this->propulsionSystem = [];
        
        if ($this->propulsionType === "ICE") {
            // Make one gas engine
            $this->propulsionSystem[] = new ICEngine(150, "Petrol", 0.8, 2.0, 4);
        }
        elseif ($this->propulsionType === "Electric") {
            // Make one electric motor
            $this->propulsionSystem[] = new ElectricMotor(200, "Electricity", 0.95);
        }
        elseif ($this->propulsionType === "Hybrid") {
            // Make BOTH!
            $this->propulsionSystem[] = new ICEngine(100, "Petrol", 0.7, 1.5, 4);
            $this->propulsionSystem[] = new ElectricMotor(150, "Electricity", 0.9);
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

       public function drive() {
        $sounds = [];
        foreach ($this->propulsionSystem as $engine) {
            $sounds[] = $engine->work();  // Calls work() on each engine
        }
        return implode(" + ", $sounds);
    }
};
    
         
