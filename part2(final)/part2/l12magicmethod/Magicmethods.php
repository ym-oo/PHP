<?php 

// Class Object 
class Magicmethods{

    public $num;
    private $name;
    protected $age;

    public function __construct($val){


        // property_exists(classname,propertyname by string)

        // if(property_exists('Magicmethods','num')){

        //     echo $this->num = $val;
        // }else{
        //     echo "Property doesn't exists.";
        // }

        if(property_exists($this,'num')){
            echo $this->num = $val;

        }else{
            echo "Property doesn't exists.";
        }

    }
   

}




class Mymagicone{

    public $greeting = 'hello';

    public function __get($var){
        echo "You not yet defined this \"${var}\" property. <br/>";
    }

    public function __set($var,$val){
        echo "You not yet defined this \"${var}\" property.so your value \"${val}\" is can not set <br/>";
    }

}


class Mymagictwo{

    public function sayhi(){
        echo "Hello i am sayhi non-static method <br/>";
    }

    public static function saybye(){
        echo "Hello i am saybye static method <br/>";
    }

    // for non static method 
    public function __call($method,$vals){
        // echo "You not yet defined this \"${method}\" non-static method. so your parameter \"${vals}\" is cannot set <br/>";
        echo "You not yet defined this \"${method}\" non-static method."."<pre>".print_r($vals,true)."</pre>"; 
    }


    // for static method
    public static function __callstatic($method,$vals){
        echo "You not yet defined this \"${method}\" static method."."<pre>".print_r($vals,true)."</pre>"; 
    }

}


class Mymagicthree{

    public function __invoke(){
        echo "Hello sir, i am working cuz you are trying to print out your class object as method.";
    }
}



class Mymagicfour{

    public function __toString(){
        echo "Hello sir, i am working cuz you are trying to print out your class object. <br/>";
    }

}



echo "This is Magic Methods </br>";

$obj = new Magicmethods(100);


echo "<hr/>";


$obj1 = new Mymagicone();
echo $obj1->greeting; // hello
echo "<br/>";
echo $obj1->hifi;  // You not yet defined this "hifi" property

$obj1->byebye = "Good Bye"; // You not yet defined this "byebye" property.so your value "Good Bye"is can not set


echo "<hr/>";

$obj2 = new Mymagictwo();
$obj2->sayhi(); // Hello i am sayhi non-static method
$obj2::saybye(); // Hello i am saybye static method

$obj2->sayhifi(); // You not yet defined this "sayhifi" non-static method.
$obj2->sayhifi('greeting'); // You not yet defined this "sayhifi" non-static method.with array values
$obj2->sayhifi('greeting','bye bye'); // You not yet defined this "sayhifi" non-static method.with array values

$obj2::sayhaylo(); // You not yet defined this "sayhaylo" static method.
$obj2::sayhaylo('greeting'); // You not yet defined this "sayhaylo" static method.with array values
$obj2::sayhaylo('greeting','bye bye'); // You not yet defined this "sayhaylo" static method.with array values

echo "<hr/>";

$obj3 = new Mymagicthree();
$obj3(); // Hello sir, i am working cuz you are trying to print out your class object as method.

echo "<hr/>";

// $obj4 = new Mymagicfour();
// echo $obj4; // Hello sir, i am working cuz you are trying to print out your class object.

echo "<hr/>";


?>