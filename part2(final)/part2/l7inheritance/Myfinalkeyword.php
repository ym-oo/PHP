<?php 

// Note :: final keywords is used for restrict method and class not to be share with child class 

class Myfinalkeyword{
    
    public $fullname = "Aung Kyaw Kyaw";
    public $city = "Mandalay";
    public $email = "aungkyawkyaw@gmail.com";
    public $password = "98765";
 
    public function getaccess(){
       echo "This is site login : email is $this->email & password is $this->password .<br/>";
    }
 
    final public function getinfo(){
       echo "Name is $this->fullname & City is $this->city . <br/>";
    }
 
}


class Developerlogin extends Myfinalkeyword{

    public function gitlablogin(){
        echo "This is gitlab login : email is $this->email & password is $this->password .<br/>";
    }


    // public function getinfo(){
    //     echo "My full name is $this->fullname & Current city is $this->city . <br/>";
    // }

}


echo "This is final Keyword <br/>";

$obj1 = new Myfinalkeyword();
echo $obj1->fullname . "<br/>";
$obj1->getaccess();
$obj1->getinfo();



echo "<hr/>";


$devobj = new Developerlogin();
echo $devobj->fullname . "<br/>";
$devobj->gitlablogin();
$devobj->getaccess();
$devobj->getinfo();



echo "<hr/>";



?>