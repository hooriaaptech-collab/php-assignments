<?php
function checkPrime($number) {
    
    if ($number <= 1) {
        return "$number prime number nahi hai.";
    }

    
    for ($i = 2; $i < $number; $i++) {
        if ($number % $i == 0) {
            return "$number prime number nahi hai.";}
    }

    return "$number ek Prime number hai!";
}


echo checkPrime(7) . "\n";
echo checkPrime(10) . "\n";
?>