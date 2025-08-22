<?php
class Animal {
    public $name;
    public $weight;

    public function __construct($name, $weight) {
        $this->name = $name;
        $this->weight = $weight;
    }

    public function __destruct() {
        echo "Deleting the Animal Object";
    }

    // Function to get the animal details
    public function get_details() {
        echo "Name: " . $this->name . "<br>" . "Weight: " . $this->weight . "kg<br>";
    }
}

// Derived class
class King extends Animal {
    public $type;

    // if the derived class has constructor, then it will not initialize the attributes inside the base class
    public function __construct($type){
        $this->type = $type;
    }

    public function print_king() {
        echo "King name is: " . $this->name . "<br>";
        echo "King weight is: " . $this->weight . "kg<br>";
        echo "King type is: " . $this->type;
    }
}

class 

// Creating an instance of the derived class
$lionKing = new King('Simba', 300);   
// $lionKing = new King('Lion');
$lionKing->get_details();
$lionKing->print_king();
?>

<?php
// Abstract class
abstract class Car {
    // Abstract methods
    abstract public function start();
    abstract public function stop();

    public function getData() {
        echo "Sending the data<br>";
    }
}

// Concrete class extending the abstract class
class Sedan extends Car {
    public function start() {
        echo "Sedan is starting<br>";
    }

    public function stop() {
        echo "Sedan is stopping<br>";
    }
}

// Using the class
$myCar = new Sedan();
$myCar->start();
$myCar->getData();
$myCar->stop();
?>

