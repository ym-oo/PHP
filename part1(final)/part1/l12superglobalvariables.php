<?php 

// =>Super Global Variables 
// 1. $GLOBALS
// 2. $_SERVER 
// 3. $_REQUEST 
// 4. $_POST 
// 5. $_GET 
// 6. $_ FILES 
// 7. $_ENV 
// 8. $_COOKIE
// 9. $_SESSION 


// => 1. $GLOBALS

$x = 100;
$y = 200;

// *error 
// function sumresultone(){
//     $total = $x+$y;
//     return $total;
// }

// echo sumresultone();
// echo total;



function sumresultone(){
    $GLOBALS['total'] = $GLOBALS['x']+$GLOBALS['y'];
    echo $GLOBALS['total'];
}

echo sumresultone();        //300
echo $GLOBALS['total'];     //300
echo $total;                //300

echo "<hr/>";



// => 2. $_SERVER
echo $_SERVER["PHP_SELF"];                  // ***  /phpbatch4/part1/l12superglobalvariables.php
echo "<hr/>";
echo $_SERVER["SCRIPT_NAME"];               //***  /phpbatch4/part1/l12superglobalvariables.php     
echo "<hr/>";
echo $_SERVER["HTTP_USER_AGENT"];           // *** Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36
echo "<hr/>";
echo $_SERVER["HTTP_HOST"];                 //*** localhost
echo "<hr/>";
echo $_SERVER["SERVER_NAME"];               //*** localhost (Return the name of host server = eg: www.yourdomain.com)
echo "<hr/>";
echo $_SERVER["SERVER_SOFTWARE"];           // Apache/2.4.58 (Ubuntu)
echo "<hr/>";
echo $_SERVER["SERVER_PORT"];               //*** 80
echo "<hr/>";
echo $_SERVER["SERVER_PROTOCOL"];           // HTTP/1.1
echo "<hr/>";
echo $_SERVER["SERVER_SIGNATURE"];          //*** Apache/2.4.58 (Ubuntu) Server at localhost Port 80
echo "<hr/>";
echo $_SERVER["REQUEST_METHOD"];            //*** GET
echo "<hr/>";
echo $_SERVER["REMOTE_ADDR"];               // ::1
echo "<hr/>";
echo $_SERVER["SCRIPT_FILENAME"];           //*** /var/www/html/phpbatch4/part1/l12superglobalvariables.php
echo "<hr/>";

// http://localhost/phpbatch4/part1/l12superglobalvariables.php?aungaung
echo $_SERVER["QUERY_STRING"];              //*** aungaung
echo "<hr/>";

?>