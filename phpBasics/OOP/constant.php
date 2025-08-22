<?php
    // constants can be access through scope resolution operation outisde the class
    // constants can be access though 'self' keyword inside the class

    class Car{
        const MODEL = 'Scorpio';

        public function print_model(){
            echo self::MODEL;
        }
    }

    $myCar = new Car();
    $myCar->print_model();

    echo "P</br>Printing using scope resolution operator: ".Car::MODEL;

?>