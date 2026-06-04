<?php 

ini_set('display_errors',1);


class Course{
    public $courseidx;

    public function __construct($val){
        $this->courseidx = $val;
    }

    public function getcourseidx(){
        echo "Course Idx is = ". $this->courseidx . "<br/>";
    }

}

class Lesson extends Course{

    public $lessonidx;

    public function __construct($val){
        $this->lessonidx = $val;
    }

    public function getlessonidx(){
        echo "Lesson idx is = ". $this->lessonidx . "<br/>";
    }


}


echo "This is Dependency Injection </br>";


$getcourse = new Course(1);
$getcourse->getcourseidx(); // Course Idx is = 1



$getlesson = new Lesson(20);
$getlesson->getlessonidx(); // Lesson idx is = 20

$getlesson->getcourseidx(); // Course Idx is =

// $getcourse->getlessonidx(); // error

echo "<hr/>";


// => Parent to Child 

class Vehicle{

    public $modelnumber;
    public $evcarobj;
    public $carmodelobj;

    public function __construct($val,$price,$type){
        $this->modelnumber = $val;
        $this->evcarobj = new Evcar($price);
        $this->carmodelobj = new Carmode($type);
    }

    public function getmodelnumber(){
        echo "Vehicle Model is = ".$this->modelnumber."<br/>";
    }

}

class Evcar extends Vehicle{

    public $price;

    public function __construct($price){
        $this->price = $price;
    }

    public function getprice(){
        echo "Ev Car Price is = ". $this->price. "<br/>";
    }

}


class Carmode extends Vehicle{

    public $type;

    public function __construct($type){
        $this->type = $type;
    }

    public function gettype(){
        echo "Car Type is = ". $this->type. "<br/>";
    }

}



$getvehicle = new Vehicle(1111,200000,"Luxury");
$getvehicle->getmodelnumber(); // Vehicle Model is = 1111


$getevcar = new Evcar(300000);
$getevcar->getprice(); // Ev Car Price is = 300000

$getevcar = new Carmode('Jong Jong');
$getevcar->gettype(); //Car Type is = Jong Jong

$getvehicle->evcarobj->getprice(); // Ev Car Price is = 200000
$getvehicle->carmodelobj->gettype(); // Car Type is = Luxury


echo "<hr/>";



// => Child to Parent

class Phone{

    public $brand;


    public function __construct($val){
        $this->brand = $val;
    }

    public function getbrand(){
        return "Phone brand is = ". $this->brand. "<br/>";
    }

}

class Phonemodel extends Phone{

    public $price;

    public function __construct($val,Phone $phone){
        $this->price = $val;
        $this->brand = $phone->getbrand();
    }

    public function getprice(){
        echo "Price is = ". $this->price ."<br/>";
    }

}

$phoneobj = new Phone("iPhone");
echo $phoneobj->getbrand(); // Phone brand is = iPhone

$phonemodelobj = new Phonemodel(500,$phoneobj);
$phonemodelobj->getprice(); // Price is = 500

// passing by properties
echo $phonemodelobj->getbrand(); // Phone brand is = Phone brand is = iPhone
echo $phonemodelobj->brand; // Phone brand is = iPhone

?>