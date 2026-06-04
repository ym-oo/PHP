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


// $stmt = "UPDATE students SET lastname = 'zaw' WHERE id=2";

//      if(mysqli_query($conn,$stmt)){
//          echo "Table Create Successfully";
//      }else{
//          echo "Error Found";
//      }

//      mysqli_close($conn);





// (i) MySQLi Object-Oriented 


//  $conn = new mysqli("localhost","root","Smt*2352","phpdbtwo");

//  if($conn->connect_errno){

//     // echo "Connection Failed". $conn->connect_errno;
//     // exit();

//     die("Connection Failed : ".$conn->connect_errno);

//  }else{
//     echo "Connected Successfully <br/>";
//  }

 
//  $stmt = "UPDATE students SET lastname = 'moe' WHERE id=1";


//     if($conn->query($stmt)){
//         echo "Update Successfully";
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

//     $stmt = "UPDATE students SET city = 'Mandalay' WHERE id=6";

//     $conn->exec($stmt);

//     echo "Update Successfully <br/>";


// }catch(PDOException $e){
//     echo "Error Found : ".$e->getMessage();
// }

// $conn = null;


?>