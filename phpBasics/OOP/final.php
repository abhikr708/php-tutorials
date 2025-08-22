<?php
// final keyword in php is used to prevent inheritance or overriding. It can be applied to classes and methods

final class baseClass{
    final public function myFunc(){
        echo "Final function running";
    }
    public function newfunc(){
        echo "I am inside new function"; 
    }
}
class derivedClass extends baseClass{
    // this will cause error while inheriting the baseClass
    public function myFunc(){
        // this will cause error, we cannot override a final function
        echo "I am inside derived class myFunc";
    }
}
$myObj = new derivedClass();
$myObj->myFunc(); // this will cause error
$myObj->newfunc();