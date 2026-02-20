<?php
require_once 'Car.php';
require_once 'Tire.php';
echo 'wassiup <br>';
$car = new Car("Red", "Audi", 1980,  "ICEngine");
echo $car->makeNoise();
echo '<br>';
echo $car->pressure();

echo "=== TESTING CARS ===<br>";

// Test 1: ICE Car
echo "<br>1. ICE Car: ";
$car1 = new Car("Red", "Audi", 1980, "ICE");
echo $car1->makeNoise() . "<br>";
echo "Driving sounds: " . $car1->drive() . "<br>";
echo "Tires: " . $car1->pressure();

// Test 2: Electric Car
echo "<br>2. Electric Car: ";
$car2 = new Car("Blue", "Tesla", 2023, "Electric");
echo $car2->makeNoise() . "<br>";
echo "Driving sounds: " . $car2->drive() . "<br>";
echo "Tires: " . $car2->pressure();

// Test 3: Hybrid Car
echo "<br>3. Hybrid Car: ";
$car3 = new Car("Green", "Toyota", 2023, "Hybrid");
echo $car3->makeNoise() . "<br>";
echo "Driving sounds: " . $car3->drive() . "<br>";
echo "Tires: " . $car3->pressure();
?>