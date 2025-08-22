<?php

/* Abstract classes and methods are when the parent class has a named method, but need its child class(es) to fill out the tasks.

An abstract class is a class that contains at least one abstract method. An abstract method is a method that is declared, but not implemented in the code.

An abstract class or method is defined with the abstract keyword: */

/* When inheriting from an abstract class, the child class method must be defined with the same name, and the same or a less restricted access modifier. So, if the abstract method is defined as protected, the child class method must be defined as either protected or public, but not private. Also, the type and number of required arguments must be the same. However, the child classes may have optional arguments in addition.

So, when a child class is inherited from an abstract class, we have the following rules:

The child class method must be defined with the same name and it redeclares the parent abstract method
The child class method must be defined with the same or a less restricted access modifier
The number of required arguments must be the same. However, the child class may have optional arguments in addition
Let's look at an example: */4

    // abstract class
    abstract class Car{
        // abtract functions
        abstract public function start();
        abstract public function stop();

        public function getData(){
            echo "Sending the data"; 
        }
    }

    // child class1
    class Mahindra extends Car{
        // function definition should be same as Parent class
        // all the abstract functions of parent class must be defined in child class
        public function start(){
            echo "Car started";
        }   
        public function stop(){
            echo "Car stopped";
        }
    }

    abstract class Toyota extends Car{
        abstract public function safety();
        public function start(){
            echo "Car started";
        }   
        public function stop(){
            echo "Car stopped";
        } 
    }
    
    class Lexus extends Toyota{
        public function safety(){
            echo "Lexus offers high safety";
        }
    }

    $scorpio = new Mahindra();
    $scorpio->start();
    echo "</br>"; 
    $scorpio->getData();



    $land_cruizer = new Toyota();
    $land_cruizer->stop();

    $myLexus = new Lexus();
    echo "</br>";
    $myLexus->safety();

?>
