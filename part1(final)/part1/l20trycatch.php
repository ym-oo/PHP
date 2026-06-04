<?php 

function mycolor($color){

    if($color !== "red"){
                // new Exception(message)
        throw new Exception("I hate $color color");
    }

    return "Yeah! my fav color is $color";

}


echo mycolor("red");





function mynum($base,$power){

    if($power > 3){
        throw new Exception("We not allow over $power");
    }

    $result = pow($base,$power);
    return $result;
}


echo mynum(2,3);



// => try..catch Statement 

// try{
//     code to be executed
// }catch(Exception $e){
//     code to exception is catched
// }



function mycolur($color){

    if($color !== "red"){
        throw new Exception("I hate $color color");
    }

    return "Yean!, my fav color is $color";

}

// echo mycolur("black");


try{
    echo mycolur("black");
}catch(Exception $e){
    echo "You Should not try with this color";
}


try{
    echo mycolur("black");
}catch(Exception $e){
    echo $e->getMessage();
}



try{
    echo mycolur("red");
}catch(Exception $e){
    echo $e->getMessage();
}





function mypower($base,$power){

    if($power > 5){
        throw new Exception("We not allow over $power");
    }

    $result = pow($base,$power);
    return $result;
}


// echo mypower(2,6);


try{
    echo mypower(2,6);
}catch(Exception $e){
    echo "You Should not over.". $e->getMessage();
}

try{
    echo mypower(2,3);
}catch(Exception $e){
    echo "You Should not over.". $e->getMessage();
}


// => try..catch..finally Statement 

// try{
//     code to be executed
// }catch(Exception $e){
//     code to exception is catched
// }finally{
//     code that always runs regardless of weather an exception was catch or not ! 
// }





function mycalculate($base,$power){

    if($power > 3){
        throw new Exception("We not allow over $power");
    }

    $result = pow($base,$power);
    return $result;
}


// echo mycalculate(2,4);

try{
    echo mycalculate(2,4);
}catch(Exception $e){
    echo "You should not over . ".$e->getMessage();
}finally{
    echo "<br/>";
    echo " hay there!! I am joker";
}


try{
    echo mycalculate(2,2);
}catch(Exception $e){
    echo "You should not over . ".$e->getMessage();
}finally{
    echo "<br/>";
    echo " hay there!! I am joker";
}


?>