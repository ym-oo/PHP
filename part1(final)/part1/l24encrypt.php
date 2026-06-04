<?php 

function setpassword($plaintext){
    $passcode = $plaintext;
    echo $passcode;
}

setpassword('password123');

echo "<br/>";

function passworddef($plaintext){
    $passcode = password_hash($plaintext,PASSWORD_DEFAULT); // dyn code
    echo "Before Encrypt = {$plaintext} , After Encrypt = {$passcode}";
    echo strlen($passcode);
}

passworddef("password123"); // Before Encrypt =  , After Encrypt = $2y$10$CrqGG6X7KbQTrPvtuedP5.SWIB9HytuNy42JNcst3RQD38YSu17/C 60
echo "<br/>";

function passwordbcr($plaintext){
    $passcode = password_hash($plaintext,PASSWORD_BCRYPT); // dyn code
    echo "Before Encrypt = {$plaintext} , After Encrypt = {$passcode} ";
    echo strlen($passcode);
}

passwordbcr("password123"); // Before Encrypt = password123 , After Encrypt = $2y$10$CT19r1deEp9XtT5JEe1LT.OOEEuCcpruvZjdHtBm1x5JIqGH.A7om 60

echo "<br/>";



function passworddecry(){

    $plaintextone = "password123";
    $endccodeone = password_hash($plaintextone,PASSWORD_DEFAULT);

    $plaintexttwo = "password123";
    $enccodetwo = password_hash($plaintexttwo,PASSWORD_BCRYPT);

    // echo "Encrypt Code One = {Sencodeone} ";
    // echo "Encrypt Code Two = {Sencodetwo} ";

    $verify = password_verify($plaintextone,$enccodetwo);

    if($verify){
        echo "Oki";
    }else{
        echo "Failed";
    }

}

passworddecry(); // oki

echo "<br/>";

function passwordmd5($plaintext){

    // Message-Digest = md5(string,binary)
    // Note:: binary = TRUE/true / FALSE/false;
    // TRUE/true = RAW 16 characters binary format 
    // FALSE/false = DEFAULT 32 characters hax number 


    $passcode1 = md5($plaintext);   // static
    echo "Before Encrypt = {$plaintext}  , After Encrypt md5 = {$passcode1}  <br/>";  // Before Encrypt = password123  , After Encrypt md5 = 482c811da5d5b4bc6d497ffa98491e38
    echo strlen($passcode1); // 32  
    echo "<br/>";

    $passcode2 = md5($plaintext,FALSE);   // static
    echo "Before Encrypt = {$plaintext}  , After Encrypt md5 by FALSE = {$passcode2} <br/>"; // Before Encrypt = password123  , After Encrypt md5 by FALSE = 482c811da5d5b4bc6d497ffa98491e38
    echo strlen($passcode2); // 32
    echo "<br/>";

    $passcode3 = md5($plaintext,TRUE);   // static
    echo "Before Encrypt = {$plaintext}  , After Encrypt md5 by TRUE = {$passcode3} <br/>"; //Before Encrypt = password123 , After Encrypt md5 by TRUE = H,��մ�mI��I8
    echo strlen($passcode3); // 16
    echo "<br/>";

}

passwordmd5("password123");




function passwordmd5verify($plaintext){

    $getpassword = "482c811da5d5b4bc6d497ffa98491e38";

    if($getpassword == md5($plaintext)){
        echo "Password match with 32 chars hax number <br/>";
    }elseif($getpassword === md5($plaintext,TRUE)){
        echo "Password match with 16 chars binary format"; // can't match cuz it's a binary
    }else{
        echo "Password do not match";
    }

}


passwordmd5verify("password123");



function passwordsha1($plaintext){

    // Secure Hash Algorithm = sha1(string,binary)
    // Note:: binary = TRUE/true / FALSE/false;
    // TRUE/true = RAW 20 characters binary format 
    // FALSE/false = DEFAULT 40 characters hax number 


    $passcode1 = sha1($plaintext);   // static
    echo "Before Encrypt = {$plaintext}  , After Encrypt sh1 = {$passcode1} <br/>";  // Before Encrypt = password123  , After Encrypt sha1 by FALSE = cbfdac6008f9cab4083784cbd1874f76618d2a97
    echo strlen($passcode1); // 40 
    echo "<br/>";

    $passcode2 = sha1($plaintext,FALSE);   // static
    echo "Before Encrypt = {$plaintext}  , After Encrypt sh1 by FALSE = {$passcode2} <br/>"; //  Before Encrypt = password123  , After Encrypt sha1 = cbfdac6008f9cab4083784cbd1874f76618d2a97
    echo strlen($passcode2); // 40
    echo "<br/>";

    $passcode3 = sha1($plaintext,TRUE);   // static
    echo "Before Encrypt = {$plaintext}  , After Encrypt sh1 by TRUE = {$passcode3} <br/>"; // Before Encrypt = password123  , After Encrypt sha1 by TRUE = ���`�ʴ7��чOva�*�
    echo strlen($passcode3); // 20
    echo "<br/>";
}


passwordsha1("password123");



function passwordsha1verify($plaintext){

    $getpassword = "cbfdac6008f9cab4083784cbd1874f76618d2a97";

    if($getpassword == sha1($plaintext)){
        echo "Password match with 32 chars hax number <br/>";
    }elseif($getpassword === sha1($plaintext,TRUE)){
        echo "Password match with 16 chars binary format <br/>"; // can't match cuz it's binary
    }else{
        echo "Password do not match <br/>";
    }

}


passwordsha1verify("password123");


function  passwordcrypt($plaintext){
    // => crypt(string,key)

    $cryptkey = "456789ABCDEFG";
    $passcode = crypt($plaintext,$cryptkey); // static code 
    echo "Before Encrypt = {$cryptkey} , After  Encrypt = {$passcode} <br/>";  
    echo strlen($passcode)."<br/>"; // 13


}

passwordcrypt("password123");  // Before Encrypt = 456789ABCDEFG , After  Encrypt = 45X0h1uT9HvTw



function passwordcryptverify($plaintext){

    $getpassword = "45X0h1uT9HvTw";
    $cryptkey = "456789ABCDEFG";

    if($getpassword == crypt($plaintext,$cryptkey)){
        echo "Password match <br/>";
    }else{
        echo "Password do not match <br/>";
    }

}

passwordcryptverify("password123");





function strongpassword($plaintext){

    $cryptkey = "456789ABCDEFG";
    $newpassword = crypt(sha1(md5($plaintext)),$cryptkey); // static


    // $newpassword = md5($plaintext);
    // $newpassword = sha1($newpassword);
    // $newpassword = crypt($newpassword,$newpassword); // static  // Before Encrypt = password123  , After Encrypt = 926wQBSqLwkTE


    echo "Before Encrypt = {$plaintext}  , After Encrypt = {$newpassword} <br/>";  //Before Encrypt = password123  , After Encrypt = 45QUhSRh116Mw
    echo strlen($newpassword) ."<br/>"; // 13 
}


strongpassword("password123");




function strongpasswordverify($plaintext){

    // $getpassword = "926wQBSqLwkTE";
    // $cryptkey = "456789ABCDEFG";

    // if($getpassword === crypt(sha1(md5($plaintext)),$cryptkey)){
    //     echo "Password match ";
    // }else{
    //     echo "Password do not match";
    // }


    $getpassword = "926wQBSqLwkTE";
    if($getpassword === crypt(sha1(md5($plaintext)),sha1(md5($plaintext)))){
        echo "Password match ";
    }else{
        echo "Password do not match";
    }


}


strongpasswordverify("password123");

?>