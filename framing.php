<?php

function millimetersToMeters($length) {
    return $length / 1000;
}

function getArea($width, $height) {
    return $width * $height;
}

/**
 * Price = A^2 + 90A + 5
 * @param $width int Frame width
 * @param $height int Frame height
 * @return float|int
 */
function getPrice($width, $height) {
    $area = getArea($width, $height);

    return ($area * $area) + (90 * $area) + 5;
}

// Retrieve width & height of frame in mm, convert to m
$width = millimetersToMeters($_POST['f_width']);
$height = millimetersToMeters($_POST['f_height']);

// Calculate price, convert to 2 decimal places
$price = number_format(getPrice($width, $height), 2);

// Display price
echo "Price: £{$price}";
