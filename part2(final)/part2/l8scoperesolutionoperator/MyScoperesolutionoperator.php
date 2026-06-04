<?php 



class MyScoperesolutionoperator{

   // Member Constant Variables 
   const GREETING = "Hello Friend. Good evening from Thailand.";
   const THANKS = "Hi Friend. Thanks for visiting our country.";

   public $fullname = "Aung Kyaw Kyaw";

   // Member Methods 

   public function sayhifi(){
    echo self::GREETING;
   }


   public function saybye(){
    echo static::THANKS;
   }


   public function __construct(){
      echo "I am start working by automatically from Main class <br/>";
   }



}

class Child1 extends MyScoperesolutionoperator{

}


class Child2 extends MyScoperesolutionoperator{


   const GREETING = "Hello Student. Good morning from Srilanka.";
   const THANKS = 'Hi Student. See you again.';


     public function sayhello(){
      echo self::GREETING;
     }
  
  
     public function sayseeyou(){
      echo static::THANKS;
     }

}




class Child3 extends MyScoperesolutionoperator{

   public function __construct(){
      parent::__construct();

      // parent::saybye();
      echo "I am start working by automatically from Sub class <br/>";
   }

}


echo "This is Scope Resolution Operator </br>";

$obj = new MyScoperesolutionoperator();
echo $obj->fullname. "<br/>";
echo $obj::GREETING . "<br/>"; // we can call sro
echo MyScoperesolutionoperator::GREETING . "<br/>"; // Hello Friend. Good evening from Thailand.

$obj->sayhifi(); // Hello Friend. Good evening from Thailand.
echo "<br/>";
$obj->saybye(); // Hi Friend. Thanks for visiting our country.
echo "<br/>";

echo "<hr/>";
echo "<hr/>";


$ch1 = new Child1();
echo $ch1->fullname. "<br/>"; // Aung Kyaw Kyaw
echo $ch1::GREETING . "<br/>"; // Hello Friend. Good evening from Thailand.
echo Child1::GREETING . "<br/>"; // Hello Friend. Good evening from Thailand.


$ch1->sayhifi(); // Hello Friend. Good evening from Thailand.
echo "<br/>";
$ch1->saybye(); // Hi Friend. Thanks for visiting our country.


echo "<hr/>";
echo "<hr/>";


$ch2 = new Child2();
echo $ch2->fullname. "<br/>"; // Aung Kyaw Kyaw
echo $ch2::GREETING . "<br/>"; // Hello Student. Good morning from Srilanka.
echo Child2::GREETING . "<br/>"; // Hello Student. Good morning from Srilanka.


$ch2->sayhifi(); // Hello Friend. Good evening from Thailand. self::
echo "<br/>";
$ch2->saybye(); // Hi Student. See you again. static::

echo "<br/>";
$ch2->sayhello(); // Hello Student. Good morning from Srilanka. self::
echo "<br/>";
$ch2->sayseeyou(); // Hi Student. See you again. static::


echo "<hr/>";
echo "<hr/>";

$ch3 = new Child3(); // I am start working by automatically from Main class / I am start working by automatically from Sub class
echo $ch3->fullname. "<br/>"; // Aung Kyaw Kyaw
echo $ch3::GREETING . "<br/>"; // Hello Friend. Good evening from Thailand.
echo Child3::GREETING . "<br/>"; // Hello Friend. Good evening from Thailand.


$ch3->sayhifi(); // Hello Friend. Good evening from Thailand. self::
echo "<br/>";
$ch3->saybye(); // Hi Friend. Thanks for visiting our country. static::


echo "<hr/>";

?>