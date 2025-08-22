<?php

    class Fruits {
        public $name;
        public $color;

        // Constructor method name was misspelled and missing visibility
        public function __construct($name, $color) {
            $this->name = $name;
            $this->color = $color;
        }

        // Destructor
        public function __destruct(){
            echo "I am inside destructor";
        }

        // Return a string combining name and color
        public function getValue() {
            return $this->name . ', ' . $this->color;
        }
    }

    $apple = new Fruits('Apple', 'red');
    echo $apple->getValue();

?>
