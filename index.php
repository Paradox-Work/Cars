<?php
require_once 'Car.php';
require_once 'Tire.php';
echo 'wassiup <br>';
$car = new Car("Red", "Audi", 1980,  "ICEngine");
echo $car->makeNoise();
echo '<br>';
echo $car->pressure();
?>