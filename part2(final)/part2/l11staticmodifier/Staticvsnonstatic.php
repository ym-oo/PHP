<?php 

class Staticvsnonstatic{

    // Member variables 

    // Non-static property 
    public $fullname = "Honey Nway Oo";

    // Static property 
    public static $city = "Yangon";

    // Constant
    const GENDER = "Female";


    // Member Methods
    // Non-static method can call Static property and Non-static property
    // Non-static method can call Static method and Non-static method


    // Static method can not call Non-static property but constant can call
    // Static method can not call Non-static method



    // Non-static method 

    public function getname(){
        echo "I am Non-static method <br/>";

        echo "Name is $this->fullname <br/>";
    }


    public function getcity(){
        echo "I am Non-static method <br/>";

        echo "City is " . self::$city . "<br/>";
    }


    public function getgender(){
        echo "I am Non-static method <br/>";

        echo "Gender is " . self::GENDER . "<br/>";
    }





    


    // Static method 
    public static function getstaticcity(){
        echo "I am Static method <br/>";

        echo "City is " . self::$city ." & hometown is " . static::$city . "<br/>";
    }


    public static function getstaticgender(){
        echo "I am Static method <br/>";

        echo "Gender is " . self::GENDER . "<br/>";
    }





    public function car(){
        echo "I am Non-static method <br/>";

        $brand = self::carbrand();
        echo "I bought a new ${brand} car. <br/>";
    }



    public static function carbrand(){
        return "Toyota LEXUS LX570";
    }



    public function mobilebrand(){
        return "iPhone 16 Pro Max <br/>";
    }



    public function beforebuy(){
        echo "I am Non-static method <br/>";
        
        $brand = $this->mobilebrand();
        echo "I am thinking about to buy a new ${brand}. <br/>";
    }


}


echo "This is Static vs Non-static Modifier <br/>";

$obj = new Staticvsnonstatic();
echo $obj->fullname; // Honey Nway Oo
echo "<br/>";

echo $obj::$city; // Yangon
echo "<br/>";
echo Staticvsnonstatic::$city; // Yangon
echo "<br/>";


echo $obj::GENDER;  // Female
echo "<br/>";
echo Staticvsnonstatic::GENDER; // Female
echo "<br/>";

// Non-static method 
$obj->getname(); // Name is Honey Nway Oo
$obj->getcity(); // City is Yangon
$obj->getgender(); // Gender is Female



// Static method 
$obj::getstaticcity(); // City is Yangon & hometown is Yangon
$obj::getstaticgender(); // Gender is Female

Staticvsnonstatic::getstaticcity(); // City is Yangon & hometown is Yangon
Staticvsnonstatic::getstaticgender(); // Gender is Female


echo "<hr/>";

$obj->car(); // I bought a new Toyota LEXUS LX570 car.

$obj->beforebuy(); // nI am thinking about to buy a new iPhone 16 Pro Max


echo "<hr/>";


?>