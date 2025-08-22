<?php
    // php only supports single inheritance
    // to inherit multiple properties traits are used
    // traits contains methods, abstract methods which can be used by one or multiple classes
    // traits can have any accessm modifiers (public, protected, private)
    // Used for inheritance

    trait message1{
        public function msg1(){
            echo "This is message 1"; 
        }
    }

    trait message2{
        public function msg2(){
            echo "this is message 2";
        }
    }

    class Person{
        use message1, message2;
    }

    $man = new Person();
    $man->msg1();
    echo "</br>";
    $man->msg2();
?>
