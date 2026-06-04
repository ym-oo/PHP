<?php 
ini_set('display_errors',1);


// (i) MySQLi Procedural


// $conn = mysqli_connect("localhost","root","Smt*2352","phpone");

// if(mysqli_connect_error()){
//     echo "Connection Failed ". mysqli_connect_error();
//     exit();
// }else{
//     echo "Connected Successfully <br/>";
// }


// $stmt = "CREATE DATABASE IF NOT EXISTS phpdbone";

//     if(mysqli_query($conn,$stmt)){
//         echo "Database Create Successfully";
//     }else{
//         echo "Error Found";
//     }

//     mysqli_close($conn);





// // (i) MySQLi Object-Oriented 


//  $conn = new mysqli("localhost","root","Smt*2352");

//  if($conn->connect_errno){

//     // echo "Connection Failed". $conn->connect_errno;
//     // exit();

//     die("Connection Failed : ".$conn->connect_errno);

//  }else{
//     echo "Connected Successfully <br/>";
//  }

 
//  $stmt = "CREATE DATABASE IF NOT EXISTS phpdbtwo";

//  if($conn->query($stmt)){
//     echo "Database Create Successfully";
//  }else{
//     echo "Error Found =". $conn->error;
//  }

//  $conn->close();





// (i) PDO 

$dbhost = "localhost";
$dbuser = "root";
$dbpass = "Smt*2352";

try{
    $conn = new PDO("mysql:host=$dbhost",$dbuser,$dbpass);
    $conn->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    echo "Connected Successfully <br/>";

    $stmt = "CREATE DATABASE IF NOT EXISTS phpdbthree";
    $conn->exec($stmt);


}catch(PDOException $e){
    echo "Error Found : ".$e->getMessage();
}

$conn = null;

?>