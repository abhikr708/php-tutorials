<?php

    class Car{
        public $name;
        public $model;

        // contructor
        public function __contructor($name, $model){   
            $this->name = $name;
            $this->model = $model;
        }

        public function print_details(){
            echo $this->name." " .$this->model;
        }
    }

    $myCar = new Car('Scorpio', 'New');
    $myCar.print_details();
?>