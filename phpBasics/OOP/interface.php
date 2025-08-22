<?php
    // interfaces specifies what method a class should use
    /* Interfaces make it easy to use a variety of classes in the same way, when multiple classes use the same interface, it is termed as 
    polymorphism
    An interface can be used using 'interface' keyword   
    A class that implements an interface must implement all of the interface's methods.  
    */

    interface Shape{
        public function area($first, $second=null); //optional
    }

    class Square implements Shape{
        public function area($num, $num2=null){
            return $num*$num;
        }
    }

    class Rectangle implements Shape{
        public function area($len, $bre=null){
            return $len*$bre;
        }
    }

    $mySquare = new Square();
    echo $mySquare->area(5);
    echo "</br>";

    $myrec = new Rectangle();
    echo $myrec-> area(4, 3);


    /*
    PHP - Interfaces vs. Abstract Classes
    Interface are similar to abstract classes. The difference between interfaces and abstract classes are:

    Interfaces cannot have properties, while abstract classes can
    All interface methods must be public, while abstract class methods is public or protected
    All methods in an interface are abstract, so they cannot be implemented in code and the abstract keyword is not necessary
    Classes can implement an interface while inheriting from another class at the same time
    */ 

?>
