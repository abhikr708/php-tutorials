<?php
// In PHP, inheritance is a key concept of object-oriented programming (OOP) that allows a class to inherit properties and methods from another class. Here are the main types of inheritance in PHP:

// 1. Single Inheritance
// A class inherits from a single parent class.
// This is the most common type of inheritance in PHP.
// Example:

// Copy the code
class ParentClass {
    public function greet() {
        echo "Hello from ParentClass!";
    }
}

class ChildClass extends ParentClass {
    // Inherits the greet() method
}

$child = new ChildClass();
$child->greet(); // Output: Hello from ParentClass!
// 2. Multilevel Inheritance
// A class inherits from another class, which itself inherits from a parent class.
// Example:

// Copy the code
class GrandparentClass {
    public function sayHello() {
        echo "Hello from GrandparentClass!";
    }
}

class ParentClass extends GrandparentClass {
    public function sayHi() {
        echo "Hi from ParentClass!";
    }
}

class ChildClass extends ParentClass {
    // Inherits methods from both ParentClass and GrandparentClass
}

$child = new ChildClass();
$child->sayHello(); // Output: Hello from GrandparentClass!
$child->sayHi();    // Output: Hi from ParentClass!
// 3. Hierarchical Inheritance
// Multiple child classes inherit from a single parent class.
// Example:

// Copy the code
class ParentClass {
    public function greet() {
        echo "Hello from ParentClass!";
    }
}

class ChildClass1 extends ParentClass {
    // Inherits greet() method
}

class ChildClass2 extends ParentClass {
    // Inherits greet() method
}

$child1 = new ChildClass1();
$child1->greet(); // Output: Hello from ParentClass!

$child2 = new ChildClass2();
$child2->greet(); // Output: Hello from ParentClass!
// 4. Multiple Inheritance (via Traits)
// PHP does not support multiple inheritance directly, but it allows it through traits.
// Traits are reusable pieces of code that can be included in multiple classes.
// Example:

// Copy the code
trait TraitA {
    public function methodA() {
        echo "Method from TraitA";
    }
}

trait TraitB {
    public function methodB() {
        echo "Method from TraitB";
    }
}

class MyClass {
    use TraitA, TraitB;
}

$obj = new MyClass();
$obj->methodA(); // Output: Method from TraitA
$obj->methodB(); // Output: Method from TraitB
// Summary
// Single Inheritance: One parent, one child.
// Multilevel Inheritance: Chain of inheritance.
// Hierarchical Inheritance: One parent, multiple children.
// Multiple Inheritance: Achieved using traits.
// These inheritance types allow PHP developers to write modular, reusable, and maintainable code.