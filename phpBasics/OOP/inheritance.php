<?php
class Fruit{
    public $name;
    public static $color;
    private $taste;

    public function __construct($name, $color, $taste){
        $this->name = $name;
        self::$color = $color;
        $this->taste = $taste;
    }

    // projected method
    protected function intro(){
        echo "I am inside intro";
        echo "</br>"."Printing the private member: ".$this->taste;
    }
}

// child class
class Apple extends Fruit{
    public $price;

    public function myFunc(){
        // a method inside child class can call the protected member fumnction from the parent class
        echo "Calling parent class function from child class". "</br>";
        $this->intro();
    }

}

// creating object of child class
$myApple = new Apple('Apple', 'Red', 'Sweet');
$myApple -> myFunc();
echo "</br>"."Printing the data members" ."</br>";
echo "Public: ". $myApple->name ."</br>"; 
echo "Private: ". $myApple->taste; // error-> you cannot access a private member through an object, private members can only be accessed inside a class
echo "Accessing the public member through the classname: ". Apple::$color;

?>
