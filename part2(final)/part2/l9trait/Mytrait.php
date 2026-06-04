<?php 


trait Sitelogin{

   public $fullname = "Honey Nway Oo";
   public $email = "honey@gmail.com";
   public $password = "123456";

   public function useraccess(){
      echo "This is site login . Email is $this->email & Password is $this->password. <br/>";
   }

   public function userinfo(){
      echo "Profile $this->fullname. <br/>";
   }
}


trait Devlogin{

   public function githublogin(){
      echo "This is Github login  Email is $this->email & Password is $this->password. <br/>";
   }

}


class Googleauth{

   // Method 3 
   use sitelogin,devlogin;

   public function gmaillogin(){
      echo "This is Gmail login  Email is $this->email & Password is $this->password <br/>";
   }

}

trait Mastertrait{
   use sitelogin,devlogin;
}

// Class Object 
class Mytrait extends Googleauth{

   // Method 1 
   // use Sitelogin;
   // use Devlogin;


   // Method 2 
   // use Sitelogin,Devlogin;


   // Method 4 
   use Mastertrait;

}


echo "This is Trait </br>";


$obj = new Mytrait();
$obj->gmaillogin(); // This is Gmail login . Email is aungaung@gmail.com & Profile name is aung aung
echo $obj->fullname . "<br/>"; // Honey Nway Oo
echo $obj->email . "<br/>"; // honey@gmail.com
echo $obj->password . "<br/>"; // 123456
$obj->useraccess(); // This is site login . Email is honey@gmail.com & Password is 123456.
$obj->userinfo(); // Profile Honey Nway Oo.

$obj->githublogin(); // This is Github login Email is honey@gmail.com & Password is 123456.


$ggo = new Googleauth();
$ggo->gmaillogin(); // This is Gamil login Email is & Password is . 

echo "<hr/>";

?>