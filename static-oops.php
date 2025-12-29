<?php
/**
|--------------------------------------------------------------------------
| PHP OOPS – STATIC METHODS (Question 1)
|--------------------------------------------------------------------------
|
| QUESTION SUMMARY:
| Static methods belong to the class, not to objects.
| They can be called without creating an object.
| `$this` cannot be used inside static methods.
|
|--------------------------------------------------------------------------
| QUESTION (Practical):
|--------------------------------------------------------------------------
|
| SCENARIO:
| You are building a utility class for calculations.
|
| TASK:
| 1. Create a class named MathHelper
| 2. Create a static method add($a, $b)
|    - It should return the sum of two numbers
|
| 3. Call the static method WITHOUT creating an object
|
| 4. Try to access a non-static property inside
|    a static method and explain what happens
|
|--------------------------------------------------------------------------
| CONDITIONS:
|--------------------------------------------------------------------------
|
| - Must use static keyword
| - Must use :: scope resolution operator
|
|--------------------------------------------------------------------------
| EXPECTED OUTPUT:
|--------------------------------------------------------------------------
|
| Result: 30
|
|--------------------------------------------------------------------------
| WRITE YOUR ANSWER BELOW:
|--------------------------------------------------------------------------
*/

// 👉 Write your answer here


class MathHelper{
    public static function add($a,$b){
        return $a + $b;
    }
}

$result =  MathHelper::add(10,20);


/**
|--------------------------------------------------------------------------
| PHP OOPS – STATIC METHODS (Question 2)
|--------------------------------------------------------------------------
|
| QUESTION SUMMARY:
| PHP supports Late Static Binding.
| `self::` and `static::` behave differently in inheritance.
| Many developers answer this wrong in interviews.
|
|--------------------------------------------------------------------------
| QUESTION (Very Important):
|--------------------------------------------------------------------------
|
| SCENARIO:
| You have a parent class and a child class.
|
| TASK:
| 1. Create a class ParentClass
|    - Static method: who()
|    - It should echo "I am Parent"
|
| 2. Create a class ChildClass that extends ParentClass
|    - Override static method who()
|    - It should echo "I am Child"
|
| 3. In ParentClass, create a static method callWho()
|    - Call who() using self::
|
| 4. Call callWho() using ChildClass
|    - Observe output
|
| 5. Now replace self:: with static:: in callWho()
|    - Observe output again
|
|--------------------------------------------------------------------------
| QUESTIONS TO ANSWER:
|--------------------------------------------------------------------------
|
| A) What is the output using self:: ?
| B) What is the output using static:: ?
| C) Why is the output different?
|
|--------------------------------------------------------------------------
| EXPECTED CONCEPT:
|--------------------------------------------------------------------------
|
| - Late Static Binding
| - self:: binds at compile time
| - static:: binds at runtime
|
|--------------------------------------------------------------------------
| WRITE YOUR ANSWER BELOW:
|--------------------------------------------------------------------------
*/

// 👉 Write your code + explanation here

class ParentClass{
    public static function  who(){
        echo "I am Parent</br>";
    } 

    public static function callWho(){
        self::who();
        static::who();

    }
}

class ChildClass extends ParentClass{
    public static function who(){
        echo "I am Child";
    }
}

ChildClass::callWho();

