<?php 

// 1 Jan 1970 UTC 

date_default_timezone_set("Asia/Yangon");


$getdate = getdate();
// echo $getdate;
var_dump($getdate);
echo "<pre>".print_r($getdate,true)."</pre>";

echo "This is seconds = ".$getdate["seconds"];
echo "This is minutes = ".$getdate["minutes"];
echo "This is hours = ".$getdate["hours"];



echo "This is weekday = ".$getdate["weekday"]; //Tuesday
echo "This is wday = ".$getdate["wday"]; //0=sun,1=monday
echo "This is yday = ".$getdate["yday"]; // 64 day of the year


echo "This is month = ".$getdate["month"]; //March
echo "This is mon = ".$getdate["mon"]; //3 //day of month
echo "This is mday = ".$getdate["mday"]; //5

echo "This is year = ".$getdate["year"]; //2024


echo "This is 0 = ".$getdate["0"]; //170954321


$time = time();
echo "This is 0 = ".$time; //170954321


// DATE/TIME Format
// date(format,timestampe); 

$date = date("a",$time);
echo "This is format a = ".$date; //am pm

$date = date("A",$time);
echo "This is format A = ".$date; //AM PM

$date = date("d",$time);
echo "This is format d = ".$date; // 05   //day leading zero

$date = date("D",$time);
echo "This is format D = ".$date; // Tue Sun Mon


$date = date("F",$time);
echo "This is format F = ".$date; // March


$date = date("g",$time);
echo "This is format g = ".$date; //10 //hours no leading zero 12hr

$date = date("G",$time);
echo "This is format G = ".$date; //22 // hours no leading zero 24hr


$date = date("h",$time);
echo "This is format h = ".$date; //10 // hours leading zero 12hr

$date = date("H",$time);
echo "This is format H = ".$date; //22 // hours leading zero 24hr


$date = date("i",$time);
echo "This is format i = ".$date; //01 // minute

$date = date("j",$time);
echo "This is format j = ".$date; //5 // day of month no leading 0


$date = date("l",$time);
echo "This is format l = ".$date; // Tuesday

$date = date("L",$time);
echo "This is format L = ".$date; // 1     //Leap Year (1 = true , 0 = false )


$date = date("m",$time);
echo "This is format m = ".$date; //03     // day of month leading 0

$date = date("M",$time);
echo "This is format M = ".$date; // Mar   //(Jan/Feb)


$date = date("n",$time);
echo "This is format n = ".$date; // 3   // day of month no leading 0

$date = date("r",$time);
echo "This is format r = ".$date;  // Tue, 05 Mar 2024  23:10:53 +0630


$date = date("s",$time);
echo "This is format s = ".$date; // 57 seconds


$date = date("U",$time);
echo "This is format U = ".$date;  // 1709657052


$date = date("y",$time);
echo "This is format y = ".$date; // 24 year shortcode

$date = date("Y",$time);
echo "This is format Y = ".$date; //2024

$date = date("z",$time);
echo "This is format z = ".$date; // 64 day of year 



// => date_create(time,optional timezone) with 
    // date_format(timestamp,"Y/m/d") with 
    // date_diff(new,old)

    // eg : date_create(timestamp,timezone_open("Asia/Yangon"))

                    // d-m-y
$date1 = date_create("10-01-2024");
$date2 = date_create("07-05-2024");

// echo date_format($date1,"Y/m/d");  // 2023/01/10
// echo date_format($date2,"Y-m-d");  // 2024-04-01    04 or 4 is OK


$diffone = date_diff($date2,$date1);
echo $diffone->format("%d days"); // 10 days
echo $diffone->format("%m months");  // 4 months
echo $diffone->format("%y year"); // 0 year
echo $diffone->format("%Y year");  // 00 year


                    // d-m-y
$date3 = "{$getdate['mday']}-{$getdate['mon']}-{$getdate['year']}";
$date4 = date_create($date3);

// echo $date3; // 10-6-2024
// echo date_format($date4,"Y-m-d"); // 2024-06-10

$diffone = date_diff($date4,$date2);
echo $diffone->format("%d days"); // 3 days
echo $diffone->format("%m months");  // 1 months
echo $diffone->format("%y year"); // 0 year
echo $diffone->format("%Y year");  // 00 year

$date3 = "{$getdate['mday']}-{$getdate['mon']}-{$getdate['year']}";
$date4 = date_create($date3);

// echo $date3; // 10-6-2024
// echo date_format($date4,"Y-m-d"); // 2024-06-10

$difftwo = date_diff($date4,$date2);
echo $difftwo->format("%d days"); // 3 days
echo $difftwo->format("%m months");  // 1 months
echo $difftwo->format("%y year"); // 0 year
echo $difftwo->format("%Y year");  // 00 year

echo $difftwo->format("%R%d days"); // - 3 days 
echo $difftwo->format("%R%a days"); // - 34 days 


?>



<!-- https://www.php.net/manual/en/timezones.asia.php -->