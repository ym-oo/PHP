<?php 

// phpinfo();

ini_set('display_errors',1);

// if(isset($_POST['submit'])){
//     // echo "Hay";

//     // $result = $_POST['profile'];
//     // echo $result; // error

//     $result = $_FILES;
//     // echo $result;
//     echo "<pre>".print_r($result,true)."</pre>";


//     echo $_FILES['profile']['name'] . "<br/>";
//     echo $_FILES['profile']['full_path'] . "<br/>";
//     echo $_FILES['profile']['type'] . "<br/>";
//     echo $_FILES['profile']['tmp_name'] . "<br/>";
//     echo $_FILES['profile']['error'] . "<br/>";
//     echo $_FILES['profile']['size'] . "<br/>";


//     $fileext = explode('.',$_FILES['profile']['name']);
//     echo "<pre>".print_r($fileext,true)."</pre>";
//     echo $fileext[0]. "<br/>";
//     echo $fileext[1]. "<br/>";


//     $fileextname = current(explode('.',$_FILES['profile']['name']));
//     echo $fileextname . "<br/>";

//     // $fileextension= end(explode('.',$_FILES['profile']['name']));
//     // echo $fileextension. "<br/>";

// }




// sudo chmod 777 -R assets 

// if(isset($_POST['submit'])){

//     $uploaddir = 'assets/';
//     // $uploadfile = $uploaddir.$_FILES['profile']['name']; // assets/ser1.jpg 
//     $uploadfile = $uploaddir.basename($_FILES['profile']['name']); // assets/ser1.jpg 

//     // move_uploaded_file(temp,actual path and name)
//     if(move_uploaded_file($_FILES['profile']['tmp_name'],$uploadfile)){
//         echo "File Successfully Uploaded";
//     }else{
//         echo "Try Again";
//     }

// }



// if(isset($_POST['submit'])){

//     $uploaddir = '/var/www/html/phpbatch4/part1/assets/';
//     $uploadfile = $uploaddir.basename($_FILES['profile']['name']); // assets/ser1.jpg 
//     $uploadsize = $_FILES['profile']['size'];

//     // echo $uploadsize;

//     // 60000 bit = 60 kb 
//     if($uploadsize > 60000){
//         echo "Sorry , Your file is too large";
//     }else{
//         // echo "Allowed file size";

//         // move_uploaded_file(temp,actual path and name)
//         if(move_uploaded_file($_FILES['profile']['tmp_name'],$uploadfile)){
//             echo "File Successfully Uploaded";
//         }else{
//             echo "Try Again";
//         }
//     }
    
    

// }





// if(isset($_POST['submit'])){

//     $uploaddir = '/var/www/html/phpbatch4/part1/assets/';
//     $uploadfile = $uploaddir.basename($_FILES['profile']['name']); // assets/ser1.jpg 
//     $uploadsize = $_FILES['profile']['size'];
//     $uploadtype = strtolower(pathinfo($uploadfile,PATHINFO_EXTENSION));


//     // echo $uploadsize;
//     // echo $uploadtype;

//     // 60000 bit = 60 kb 

//     if($uploadtype !== 'jpg' && $uploadtype !== 'jpeg' && $uploadtype !== 'png' && $uploadtype !== 'gif'){
//         echo "Sorry, we just allowed for JPG,JPEG,PNG & GIF file types";
//     }else{
//         // echo  "Allowed file type";

//         if($uploadsize > 60000){
//             echo "Sorry , Your file is too large";
//         }else{
//             // echo "Allowed file size";
    
//             // move_uploaded_file(temp,actual path and name)
//             if(move_uploaded_file($_FILES['profile']['tmp_name'],$uploadfile)){
//                 echo "File Successfully Uploaded";
//             }else{
//                 echo "Try Again";
//             }
//         }

//     }

    
    
    

// }



// if(isset($_POST['submit'])){

//     $uploaddir = '/var/www/html/phpbatch4/part1/assets/';
//     $uploadfile = $uploaddir.basename($_FILES['profile']['name']); // assets/ser1.jpg 
//     $uploadsize = $_FILES['profile']['size'];
//     $uploadtype = strtolower(pathinfo($uploadfile,PATHINFO_EXTENSION));
//     $ready = true;

//     // echo $uploadsize;
//     // echo $uploadtype;

//     // check file already exists or not 
//     if(file_exists($uploadfile)){
//         echo "Sorry , file already exists. <br/>";
//         $ready = false;
//     }

//     // check file size
//     if($uploadsize > 60000){
//         echo "Sorry , Your file is too large. <br/>";
//         $ready = false;
//     }

//     // check file format
//     if($uploadtype !== 'jpg' && $uploadtype !== 'jpeg' && $uploadtype !== 'png' && $uploadtype !== 'gif'){
//         echo "Sorry, we just allowed for JPG,JPEG,PNG & GIF file types";
//         $ready = false;
//     }

//     // upload 
//     if($ready){

//          // move_uploaded_file(temp,actual path and name)
//          if(move_uploaded_file($_FILES['profile']['tmp_name'],$uploadfile)){
//             echo "File Successfully Uploaded";
//         }else{
//             echo "Try Again";
//         }

//     }else{
//         echo "Sorry, your file was not uploaded";
//     }       
// }



if(isset($_POST['submit'])){

    $uploaddir = '/var/www/html/phpbatch4/part1/assets/';
    $uploadfile = $uploaddir.basename($_FILES['profile']['name']); // assets/ser1.jpg 
    $uploadsize = $_FILES['profile']['size'];
    $uploadtype = strtolower(pathinfo($uploadfile,PATHINFO_EXTENSION));
    $ready = true;
    $allowextensions = ["jpg","jpeg","png","gif"];
    $errors = [];

    // echo $uploadsize;
    // echo $uploadtype;

    // check file already exists or not 
    if(file_exists($uploadfile)){
        $errors[] =  "Sorry , file already exists. <br/>";
    }

    // check file size
    if($uploadsize > 60000){
        $errors[] = "Sorry , Your file is too large. <br/>";
    }

    // check file format
    if(in_array($uploadtype,$allowextensions) === false){
        $errors[] = "Sorry, we just allowed for JPG,JPEG,PNG & GIF file types";
    }

    // upload 
    if(empty($errors) === true){

         // move_uploaded_file(temp,actual path and name)
         if(move_uploaded_file($_FILES['profile']['tmp_name'],$uploadfile)){
            echo "File Successfully Uploaded";
        }else{
            echo "Try Again";
        }

    }else{
        echo "<pre>".print_r($errors,true)."</pre>";
    }       
}




?>

<!DOCTYPE html>
<html>
    <head>
        <title>Single Upload File</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    </head>
    <body>

        <div class="col-md-6 mx-auto mt-5">
            <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="POST" enctype="multipart/form-data">
                <div class="form-group mb-3">
                    <label for="profile">Profile Picture</label>
                    <input type="file" name="profile" id="profile" class="form-control" />
                </div>
                <input type="submit" name="submit" class="btn btn-primary rounded-0 float-end" value="Upload"  />
            </form>
        </div>

        
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    </body>
</html>


<!-- 
bit 
byte 
kilo byte 
mega byte 
giba byte 
tera byte 
peta byte 
exa byte 
zetta byte 
yotta byte 
 -->




<!-- 
 1Mb = 1024kb instead of 1000kb
 01 base 2
 
 2^0 = 1
 2^1 = 2
 2^2 = 4
 2^3 = 8
 2^4 = 16
 2^5 = 32
 2^6 = 64
 2^7 = 128
 2^8 = 256
 2^9 = 512
 2^10 = 1024

Bytes to Kb 
 Kilobytes = Bytes / 1024 
 2048/1024 = 2 Kb

 Kb to Mb 
 Megabytes = Kilobytes / 1024 
 3072/1024 = 3 Mb 


 Bytes to Mb 

 Kilobytes = Bytes / 1024 
 Megabytes = Kilobytes / 1024 


 Megabytes = Bytes / 1024x1024 

 1,050,000 / 1024x1024 = 1Mb 
 
 -->