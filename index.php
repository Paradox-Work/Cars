<?php
require_once 'Car.php';
echo 'wassiup <br>';
$car = new Car("Red", "Audi", 1980,  "ICEngine");
echo $car->makeNoise();
?>