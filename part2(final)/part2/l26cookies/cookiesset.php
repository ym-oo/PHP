<?php 

// => Syntax ( Note :: gone after browser end )
// setcookie(cookiename,value);

// setcookie('mm','Myanmar Kyat');
// echo "Cookies Set Successfully";



// => Syntax ( Note :: gone after browser end )
// setcookie(cookiename,value,expire);

// setcookie('mm','Myanmar Kyat',time()+60*60*24*3); // 3days
setcookie('mm','Myanmar Kyat',time()+(86400*3)); // 3days
echo "Cookies Set Successfully";

?>



