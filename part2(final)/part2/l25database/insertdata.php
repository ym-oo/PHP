<?php 
ini_set('display_errors',1);


// (i) MySQLi Procedural


// $conn = mysqli_connect("localhost","root","Smt*2352","phpdbone");

// if(mysqli_connect_error()){
//     echo "Connection Failed ". mysqli_connect_error();
//     exit();
// }else{
//     echo "Connected Successfully <br/>";
// }


// $stmt = "INSERT INTO students(firstname,lastname,city) VALUE('aung','kyaw','yangon');";

//     if(mysqli_query($conn,$stmt)){
//         echo "Table Create Successfully";
//     }else{
//         echo "Error Found";
//     }

//     mysqli_close($conn);





// (i) MySQLi Object-Oriented 


//  $conn = new mysqli("localhost","root","Smt*2352","phpdbtwo");

//  if($conn->connect_errno){

//     // echo "Connection Failed". $conn->connect_errno;
//     // exit();

//     die("Connection Failed : ".$conn->connect_errno);

//  }else{
//     echo "Connected Successfully <br/>";
//  }

 
//  $stmt = "INSERT INTO students(firstname,lastname,city) VALUE('aung','kyaw','yangon');";


//     if($conn->query($stmt)){
//         echo "Table Create Successfully";
//     }else{
//         echo "Error Found =". $conn->error;
//     }

//  $conn->close();





// (i) PDO 

// $dbhost = "localhost";
// $dbuser = "root";
// $dbpass = "Smt*2352";
// $dbname = "phpdbthree";

// try{
//     $conn = new PDO("mysql:host=$dbhost;dbname=$dbname",$dbuser,$dbpass);
//     $conn->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
//     echo "Connected Successfully <br/>";

//     $stmt = "INSERT INTO students(firstname,lastname,city) VALUE('aung','kyaw','yangon');";
//     $stmt .= "INSERT INTO students(firstname,lastname,city) VALUE('su','hlaing','yangon');";
//     $stmt .= "INSERT INTO students(firstname,lastname,city) VALUE('yamon','oo','yangon');";

//     $conn->exec($stmt);

//     echo "Insert Successfully <br/>";


// }catch(PDOException $e){
//     echo "Error Found : ".$e->getMessage();
// }

// $conn = null;





// $dbhost = "localhost";
// $dbuser = "root";
// $dbpass = "Smt*2352";
// $dbname = "phpdbthree";

// try{
//     $conn = new PDO("mysql:host=$dbhost;dbname=$dbname",$dbuser,$dbpass);
//     $conn->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
//     echo "Connected Successfully <br/>";

//     $conn->exec("INSERT INTO students(firstname,lastname,city) VALUES('yoon','yoon','yangon')");
//     $conn->exec("INSERT INTO students(firstname,lastname,city) VALUES('thoon','thoon','yangon')");
//     $conn->exec("INSERT INTO students(firstname,lastname,city) VALUES('mon','oo','yangon')");


//     echo "Insert Successfully <br/>";


// }catch(PDOException $e){
//     echo "Error Found : ".$e->getMessage();
// }

// $conn = null;


?>