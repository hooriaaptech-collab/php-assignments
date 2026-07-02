<?php
function areaRectangle($length, $width) {
    return $length * $width;
}


function areaTriangle($base, $height) {
    return 0.5 * $base * $height;
}


function areaCircle($radius) {
    return 3.1416 * $radius * $radius;
}

echo "Rectangle ka Area: " . areaRectangle(10, 5) . "\n";
echo "Triangle ka Area: " . areaTriangle(6, 4) . "\n";
echo "Circle ka Area: " . areaCircle(7) . "\n";
?>