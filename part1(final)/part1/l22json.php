<?php 

// json_encode(array);

// json_decode(array);
// json_decode(array,true);



$colors = ["red","green","blue"];
echo $colors; // PHP Notice:  Array to string conversion.. 
var_dump($colors);  // array(3) { [0]=> string(3) "red" [1]=> string(5) "green" [2]=>   string(4) "blue"}
echo "<br/>";
$mycolors = json_encode($colors);
echo $mycolors;  // ["red","green","blue"]  // string
var_dump($mycolors); // string(22) "["red","green","blue"]"

echo "<hr/>";


$students = ["name"=>"aung aung","age"=>25,"city"=>"yangon"];
var_dump($students); // array(3) { ["name"]=> string(9) "aung aung" ["age"]=> int(25) ["city"]=> string(6) "yangon"}
echo $students["name"];
echo $students["age"];
echo $students["city"];
echo "<br/>";
$studentinfos = json_encode($students);
echo $studentinfos; // {"name":"aung aung","age":25,"city":"yangon"}
var_dump($studentinfos);  // string(45) "{"name":"aung aung","age":25,"city":"yangon"}"

// can't print 
// echo $studentinfos["name"];
// echo $studentinfos["age"];
// echo $studentinfos["city"];

echo "<hr/>";

// => Decode by single parameter 

$studentdatas = '{"name":"aung aung","age":25,"city":"yangon"}';
$studentcode = json_decode($studentdatas);
var_dump($studentcode); // object(stdClass)#1 (3) { ["name"]=> string(9) "aung aung" ["age"]=> int(25) ["city"]=> string(6) "yangon" }
// can't print 
// echo $studentinfos["name"];
// echo $studentinfos["age"];
// echo $studentinfos["city"];
echo "<br/>";

// can print (object(stdClass) ( -> object operator ))
echo $studentcode->name . "<br/>";
echo $studentcode->age . "<br/>";
echo $studentcode->city. "<br/>";
echo "<hr/>";
foreach($studentcode as $key=>$value){
    echo $key . " is " . $value . "<br/>";
}


echo "<hr/>";

// => Decode by multi parameter 

$staffdatas = '{"name":"aung aung","age":25,"city":"yangon"}';
$staffcode = json_decode($staffdatas,true);
var_dump($staffcode); // array(3) { ["name"]=> string(9) "aung aung" ["age"]=> int(25) ["city"]=> string(6) "yangon" }
echo "<hr/>";
// can print 
echo $staffcode["name"] ."<br/>";
echo $staffcode["age"] ."<br/>";
echo $staffcode["city"] ."<br/>";


// can't print 
echo $staffcode->name;
echo $staffcode->age;
echo $staffcode->city;


?>