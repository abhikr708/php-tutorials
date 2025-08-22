

<?php
interface Driveable{
    public function start();
    public function stop();
}

class Car implements Driveable{
    public function start(){
        echo "Car is starting";
        echo "</br>";
    }
    public function stop(){
        echo "Car is stopping";
        echo "</br>";
    }
}

class Bike implements Driveable{
    public function start(){
        echo "Bike has been started";
        echo "</br>";
    }
    public function stop(){
        echo "Bike has been started";
        echo "</br>";
    }
}

function testDrive(Driveable $vehicle){
    $vehicle->start();
    $vehicle->stop();
}

// creating  object
$mycar = new Car();
$mybike = new Bike();

testDrive($mybike);
testDrive($mycar);