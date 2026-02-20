<?php 

require_once 'PropulsionSystem.php';

class ElectricMotor extends PropulsionSystem {
    
    public function __construct(
        float $power,
        string $fuelType,
        float $efficiency
    )
    { parent::__construct($power, $fuelType, $efficiency); }

    public function work(): string {
        return "Whirr Whirr!";
    }
}