<?php

function celsiusToFahrenheit($celsius) {
    return ($celsius * 9/5) + 32;
}


function fahrenheitToCelsius($fahrenheit) {
    return ($fahrenheit - 32) * 5/9;
}

$c = 37; echo "$c°C Fahrenheit mein hota hai: " . celsiusToFahrenheit($c) . "°F\n";

$f = 98.6;
echo "$f°F Celsius mein hota hai: " . fahrenheitToCelsius($f) . "°C\n";
?>















