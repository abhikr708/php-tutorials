<?php

class Car{
    public function start(){
        echo "Car started";
    }

    public function stop(){
        echo "Car stopped";
    }
}

$mycar = new Car();
$mycar->start();
$mycar->stop();