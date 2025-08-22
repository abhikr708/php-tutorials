<?php

class Laptop{
    private $properties = [];
    
    // setting the value of inaccessible property
    public function __set($name, $value){
        $this->properties[$name] = $value;
    }

    // __get(): called when needed to access the inaccessible properties
    public function __get($name){
        echo $this->properties[$name] ?? "Property $name not found";
    }
}   

$myLaptop = new Laptop();
$myLaptop->__set("model", "dell inspiron");
$myLaptop->__get("model");
