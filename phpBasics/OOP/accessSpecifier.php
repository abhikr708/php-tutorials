<?php
    class Fruit{
        public $name;
        public $color;
        public $price;

        public function setName($name){
            $this->name = $name;
        }

        protected function setColor($color){
            $this->color = $color;
        }

        private function setPrice(){
            $this->price = $price;
        }

        public function getName(){
            return $this->name;
        }
    }

    $apple = new Fruit();
    $apple->setName('Apple'); // will run
    // $apple->setColor('Red'); //error
    // $apple->setPrice(80); // error
    echo $apple->getName();
?>