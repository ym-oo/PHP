<?php 


ini_set('display_errors',1); 

require_once('dbconnect.php');
require_once('sessionconfig.php');



if($_SERVER['REQUEST_METHOD']==="POST"){
    $getemail = textfilter($_POST['email']);
    $getpassword = md5(textfilter($_POST['password']));

    // echo $getemail;
    // echo $getpassword;


    if($getemail  && $getpassword){
        loginverify($getemail,$getpassword);
    }else{
        echo "Enter Username & Password";
    }

}


function textfilter($data){
    $data = trim($data);
    $data = htmlspecialchars($data);
    $data = stripslashes($data);
    return $data;
}


function loginverify($getemail,$getpassword){

    try{

        $conn = $GLOBALS['conn'];

        $stmt = $conn->prepare("SELECT email,password FROM users WHERE email=:email AND password=:password");

        $stmt->bindParam(":email",$bindemail);
        $stmt->bindParam(":password",$bindpassword);


        $bindemail = $getemail;
        $bindpassword = $getpassword;

        echo $bindemail;
        echo $bindpassword;

        $stmt->execute();


        // echo $stmt->rowCount() . "<br/>";

        // formatprint($stmt->fetch()); // reult 1 from first row
        // formatprint($stmt->fetch(PDO::FETCH_ASSOC)); // reult 1 from first row
		// formatprint($stmt->fetch(PDO::FETCH_OBJ));
		// formatprint($stmt->fetchAll());
		// formatprint($stmt->fetchAll(PDO::FETCH_ASSOC))
		// formatprint($stmt->fetchAll(PDO::FETCH_OBJ));



        if($stmt->rowCount() == 0){
            // echo "No Data";

            redirectto('signin.php');
        }else{
            // echo "Has Data";

            setsession('email',$bindemail);
            setsession('password',$bindpassword);

            redirectto('public/planncohomedecoration/index.php');
        }


    }catch(PDOException $e){
        echo "error ". $e->getMessage();
    }


}








?>


