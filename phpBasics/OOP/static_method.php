<?php
class Animal{
    public static $value = 432.33;
    public static function greeting(){
        return "Good morning";
    }
}
class Lion extends Animal{
    public function myfunc(){
    $msg = parent::greeting();
    $val = parent::$value;
    echo $msg;
    }
}
echo "Accessing the static method outside the class"."</br>";
echo Animal::greeting();
echo Animal::$value; 
$mypet = new Lion();
$mypet->myfunc();
