<?php 
ini_set('display_errors',1);



//  The arguments (4 types)
// s = string
// i = integer 
// d = double 
// b = blob 




// (i) MySQLi Procedural


// $conn = mysqli_connect("localhost","root","Smt*2352","phpdbone");

// if(mysqli_connect_error()){
//     echo "Connection Failed ". mysqli_connect_error();
//     exit();
// }else{
//     echo "Connected Successfully <br/>";
// }


// $stmt = "INSERT INTO students(firstname,lastname,city) VALUE(?,?,?)";
// $insertstmt = mysqli_prepare($conn,$stmt);
// mysqli_stmt_bind_param($insertstmt,'sss',$firstname,$lastname,$city);

// $firstname = "maung";
// $lastname = "zaw";
// $city = "bagan";

//     mysqli_stmt_execute($insertstmt);

//     echo "Inserted Successfully";


//     mysqli_close($conn);






// $conn = mysqli_connect("localhost","root","Smt*2352","phpdbone");

// if(mysqli_connect_error()){
//     echo "Connection Failed ". mysqli_connect_error();
//     exit();
// }else{
//     echo "Connected Successfully <br/>";
// }


// $stmt = "INSERT INTO students(firstname,lastname,city) VALUES (?,?,?)";
// $insertstmt = mysqli_prepare($conn,$stmt);
// mysqli_stmt_bind_param($insertstmt,'sss',$firstname,$lastname,$city);

// $firstname = "su";
// $lastname = "su";
// $city = "bagan";
// mysqli_stmt_execute($insertstmt);


// $firstname = "zaw";
// $lastname = "zaw";
// $city = "yangon";
// mysqli_stmt_execute($insertstmt);


// $firstname = "hnin";
// $lastname = "hnin";
// $city = "mawlayine";
// mysqli_stmt_execute($insertstmt);



// echo "Inserted Successfully";


// mysqli_close($conn);











// (i) MySQLi Object-Oriented 


//  $conn = new mysqli("localhost","root","Smt*2352","phpdbtwo");

//  if($conn->connect_errno){

//     // echo "Connection Failed". $conn->connect_errno;
//     // exit();

//     die("Connection Failed : ".$conn->connect_errno);

//  }else{
//     echo "Connected Successfully <br/>";
//  }

 
// $stmt = $conn->prepare("INSERT INTO students(firstname,lastname,city) VALUE(?,?,?)");
// $stmt->bind_param('sss',$firstname,$lastname,$city);



// $firstname = "su";
// $lastname = "su";
// $city = "bago";
// $stmt->execute();

// $firstname = "zaw";
// $lastname = "zaw";
// $city = "yangon";
// $stmt->execute();


// $firstname = "hnin";
// $lastname = "hnin";
// $city = "mawlayine";
// $stmt->execute();



// echo "Inserted Successfully";



//  $stmt->close();
//  $conn->close();





// (i) PDO 

$dbhost = "localhost";
$dbuser = "root";
$dbpass = "Smt*2352";
$dbname = "phpdbthree";

try{
    $conn = new PDO("mysql:host=$dbhost;dbname=$dbname",$dbuser,$dbpass);
    $conn->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    echo "Connected Successfully <br/>";

    $stmt = $conn->prepare("INSERT INTO students(firstname,lastname,city) VALUE(:firstname,:lastname,:city)");
    $stmt->bindParam(":firstname",$firstname);
    $stmt->bindParam(":lastname",$lastname);
    $stmt->bindParam(":city",$city);


    $firstname = "su";
    $lastname = "su";
    $city = "bago";
    $stmt->execute();


    $firstname = "zaw";
    $lastname = "zaw";
    $city = "yangon";
    $stmt->execute();



    $firstname = "hnin";
    $lastname = "hnin";
    $city = "mawlayine";
    $stmt->execute();


    echo "Insert Successfully <br/>";


}catch(PDOException $e){
    echo "Error Found : ".$e->getMessage();
}

$conn = null;






?>