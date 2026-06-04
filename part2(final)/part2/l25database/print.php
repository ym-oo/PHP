<?php 


ini_set("display_errors",1);

// => (i) MySQLi Procedural 

    // => DB Connect 
    // mysqli_connect(host,dbusername,dbpassword,dbname);
    // $conn = mysqli_connect("localhost","root","Smt*2352","phpone");

// => (ii) MySQLi Object-Oriented 

        // new mysqli(servername,dbusername,dbpassword)
        // $conn = new mysqli("localhost","root","Smt*2352")



// => (iii) PDO ( PHP Data Objects )

    // new PDO("mysql:host=host;dbname=dbname",dbusername,dbpassword);

    // $conn = new PDO("mysql:host=localhost;dbname=phpone","root","Smt*2352");
    // $conn->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

    // => Method 1
    
    // $dbhost = "localhost";
    // $dbuser = "root";
    // $dbpass = "Smt*2352";
    // $dbname = "phpone";

    // $conn = new PDO("mysql:host=$dbhost;dbname=$dbname",$dbuser,$dbpass);
    // $conn->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);


    // => Method 2
                    // (Set DSN = Data Source Name)
    //   $options = [PDO::ATTR_PERSISTENT=>true,PDO::ATTR_ERRMODE=>ERRMODE_EXCEPTION];
    // $conn = new PDO("mysql:host=$dbhost;dbname=$dbname",$dbuser,$dbpass,$options);





    // => Exercise

    // => (i) MySQLi Procedural (mysqli_close($conn))
    // $conn = mysqli_connect("localhost","root","Smt*2352","phpone");


    // if(mysqli_connect_error()){
    //     echo "Connection Failed ". mysqli_connect_error();
    //     exit();

    //     die("Connection Failed ".mysqli_connect_error());

    // }else{
    //     echo "Connected Successfully.";
    // }


    // if(!$conn){
    //     echo "Connection Failed ". mysqli_connect_error();
    //     exit();

    //     die("Connection Failed ".mysqli_connect_error());
        
    // }else{
    //     echo "Connected Successfully.";
    // }







    // => (ii) MySQLi Object-Oriented ($conn->close)

    // $conn = new mysqli("localhost","root","Smt*2352","phpone");

    // if($conn->connect_error){
    //     echo "Connection Failed ". $conn->connect_error;
    //     exit();

    //     die("Connection Failed ".$connect_error);

    // }else{
    //     echo "Connected Successfully.";
    // }




    // if($conn->connect_errno){
    //     echo "Connection Failed ". $conn->connect_errno;
    //     exit();

    //     die("Connection Failed ".$connect_errno);
        
    // }else{
    //     echo "Connected Successfully.";
    // }















    // => PDO (PHP Data Objects)


    $dbhost = "localhost";
    $dbuser = "root";
    $dbpass = "Smt*2352";
    $dbname = "phpone";

    try{

        $conn = new PDO("mysql:host=$dbhost;dbname=$dbname",$dbuser,$dbpass);
        $conn->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

        echo "Connected Successfully";

    }catch(PDOException $e){
        die("Connection Failed ". $e->getMessage());
    }


?>