<?php 

// =>if statement 

$x = 10;
$y = 20;


if($x > $y){
    echo "Your condition is yes";
}

if($x < $y){
    echo "Your condition is yes";
}



// =>if else 

if($x > $y){
    echo "Yes, x greater than y";
}else{
    echo "No, x less than y";
}


// =>Short  Hand 

if($x > $y) echo "Yes, x greater than y";else echo "No, x less than y";


$color = "red";
$colorvalue = $color; // Assign by reference

echo $color;
echo $colorvalue;


if($colorvalue === "red"){
    echo "My fav color is red";
}else{
    echo "I hate red color";
}


if($colorvalue === "red"){
    echo "My fav color is $color";
}else{
    echo "I hate red color";
}


// => Logical Operator 
// &&(And) ||(Or) !(Not)


$a = 100;
$b = 200;
$c = 300;


if($a < $b && $b > $c){
    echo "it is true";
}else{
    echo "it is false";
}


if($a < $b && $b < $c){
    echo "it is true";
}else{
    echo "it is false";
}


if($a < $b || $b > $c){
    echo "it is true";
}else{
    echo "it is false";
}

    // true        false     false
            // true        false    gue= false  result = true
if($a < $b || $b > $c && $a > $c){
    echo "it is true";
}else{
    echo "it is false";
}


// true        false     false
            // true        false    gue= false  result = false
if(($a < $b || $b > $c) && $a > $c){
    echo "it is true";
}else{
    echo "it is false";
}


if(!($a < $b)){
    echo "it is true";
}else{
    echo "it is false";
}


// => if() elseif() else 

if($b > $c){
    echo "it is true";
}elseif($b === 200){
    echo "it is equal";
}else{
    echo "it is false";
}


if($b > $c) echo "it is true"; elseif($b === 200) echo "it is equal"; else echo "it is false";


if($b > $c)
    echo "it is true";
elseif($b === 200)
    echo "it is equal";
else
    echo "it is false";



// switch(condition){
//     case stmt1:
//         code to be executed;
//         break;
//     case stmt2:
//         code to be executed;
//         break;
//     default: 
//         code to be executed;
//         break;
// }



$phone = "iphone";

switch(condition){
        case "sony":
            echo "i can't buy sony phone";
            break;
        case "iphone":
            echo "i hate apple prducts";
            break;
        case "mi":
            echo "oki,i can buy";
            break;
        case "samsung":
             echo "my fav mobile product is samsung";
             break;
        default: 
            echo "i love keypad";
    }






?> 