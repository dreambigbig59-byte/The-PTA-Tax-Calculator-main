<?php

$phoneModel = "Samsung Galaxy S24"; 
$basePrice = 250000;              
$isImported = true;                


if ($isImported) {
    
    $tax = $basePrice * 0.20;
} else {
    
    $tax = 0;
}


$finalPrice = $basePrice + $tax;


echo "<h1>The final price for the $phoneModel is Rs. " . number_format($finalPrice) . "</h1>";
