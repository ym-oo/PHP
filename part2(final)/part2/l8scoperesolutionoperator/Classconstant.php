<?php 


// Properties and Methods Visiability

// Visiability                 Availablity
// public                      Anywhere : inside other classes and object instances 
// protected                   Inside the current class and any subclasses
// private                     Inside the current class only 

class Classconstant{

    const NAME = "Honey Nway Oo";
    public const CITY = "Yangon";
    protected const EMAIL = "honeynwayoo@gmail.com";
    private const PASSWORD = "123456789";

    public function getinfo(){
        echo "Name is ". self::NAME . " & She live in ". self::CITY."<br/>";
    }

    public function getaccess(){
        echo "Email is ". self::EMAIL . " & Password is  ". self::PASSWORD."<br/>";
    }

}

class Kid1 extends Classconstant{
    
}


class Kid2 extends Classconstant{

    public function getcontent(){
        echo "Name is ". self::NAME . " & She live in ". self::CITY."<br>/";
    }


    public function getemail(){
        echo "Email is ". self::EMAIL . "<br/>";
    }

    public function getpassword(){
        echo " & Password is  ". self::PASSWORD."<br/>";
    }
    
}


echo "This is Class Constant. </br>";


$obj = new Classconstant();
echo $obj::NAME ."<br/>";  //  Honey Nway Oo
echo Classconstant::CITY ."<br/>"; // Yangon 

// echo $obj::EMAIL ."<br/>"; // error cuz it's was protected
// echo Classconstant::PASSWORD ."<br/>"; // error cuz it's 


$obj->getinfo(); // Name is = Honey Nway Oo & She live in Yangon
$obj->getaccess(); // Email is = honeynwayoo@gmail.com & Password is 123456789

echo "<hr/>";

$kk1 = new Kid1();
echo $kk1::NAME ."<br/>"; // Honey Nway Oo
echo Kid1::CITY ."<br/>"; // Yangon

// echo $kk1::EMAIL ."<br/>"; // error cuz it's was protected
// echo Kid1::PASSWORD ."<br/>"; // error cuz it's 

$kk1->getinfo(); // Name is = Honey Nway Oo & She live in Yangon
$kk1->getaccess(); //  Email is = honeynwayoo@gmail.com & Password is 123456789


echo "<hr/>";

$kk2 = new Kid2();
echo $kk2::NAME ."<br/>"; // Honey Nway Oo
echo Kid2::CITY ."<br/>"; // Yangon

// echo $kk2::EMAIL ."<br/>"; // error cuz it's was protected
// echo Kid2::PASSWORD ."<br/>"; // error cuz it's was private

$kk2->getinfo(); // Name is = Honey Nway Oo & She live in Yangon
$kk2->getaccess(); //  Email is = honeynwayoo@gmail.com & Password is 123456789

$kk2->getemail(); // Email is = honeynwayoo@gmail.com
// $kk2->getpassword(); //   error cuz it's was private

echo "<hr/>";


?>