<?php 


ini_set('display_errors',1);




if(isset($_POST['submit'])){

    $uploaddir = 'assets/';
    $filename = $_FILES['profile']['name']; // assets/ser1.jpg 
    $filetmps = $_FILES['profile']['tmp_name'];
    $fileers = $_FILES['profile']['error'];
    // echo "<pre>".."</pre>";

    foreach($fileers as $idx=>$fileerr){
        // echo $idx;
    }
}




?>

<!DOCTYPE html>
<html>
    <head>
        <title>Multi Upload File</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    </head>
    <body>

        <!-- <div class="col-md-6 mx-auto mt-5">
            <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="POST" enctype="multipart/form-data">
                <div class="form-group mb-3">
                    <label for="profile">Profile Picture</label>
                    <input type="file" name="profile[]" id="profile1" class="form-control" />
                    <input type="file" name="profile[]" id="profile2" class="form-control" />
                    <input type="file" name="profile[]" id="profile3" class="form-control" />
                </div>
                <input type="submit" name="submit" class="btn btn-primary rounded-0 float-end" value="Upload"  />
            </form>
        </div> -->


        <div class="col-md-6 mx-auto mt-5">
            <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="POST" enctype="multipart/form-data">
                <div class="form-group mb-3">
                    <label for="profile">Profile Picture</label>
                    <input type="file" name="profile[]" id="profile1" class="form-control" multiple/>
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