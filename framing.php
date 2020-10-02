<?php

$valid_units = ["mm", "cm", "inch"];
$valid_postage = ["standard", "rapid"];


function convertToMeters($length, $currentUnits) {
    switch ($currentUnits) {
        case "mm":
            $multiplier = 0.001;
            break;
        case "cm":
            $multiplier = 0.01;
            break;
        case "inch":
            $multiplier = 0.0254; // https://www.google.com/search?q=inch+to+meter
            break;
        default:
            $multiplier = false;
    }

    // Invalid units provided
    if (!$multiplier) { return null; }

    return $length * $multiplier;
}

function getArea($width, $height) {
    return $width * $height;
}

// Standard postage costs 3L+4 pounds
// Rapid    postage costs 4L+8 pounds
function getPostageCost($width, $height, $postage) {
    $l = max($width, $height); // Longest edge

    switch ($postage) {
        case "standard":
            $postage = (3*$l) + 8;
            break;
        case "rapid":
            $postage = (4*$l) + 8;
            break;
        default:
            $postage = null;
    }

    return $postage;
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


// Retrieve units of measurement & check it is valid
$units = $_POST['f_units'];
if (!in_array($units, $valid_units)) { echo "Invalid units provided, please try again. Valid units include: " . implode(", ", $valid_units) ; exit(); }

// Retrieve width & height of frame, convert to meters
$width = convertToMeters($_POST['f_width'], $units);
$height = convertToMeters($_POST['f_height'], $units);
if ($width == null || $height == null) { echo "Error converting units, please try again."; exit(); }

// Retrieve postage option & check it is valid
$postage = $_POST['postage'];
if (!in_array($postage, $valid_postage)) { echo "Invalid postage provided, please try again. Valid postage includes: " . implode(", ", $valid_postage) ; exit(); }

// Retrieve email address
$email = $_POST['email'];

// Calculate frame price, postage price & total price
$price = getPrice($width, $height);
$pricePostage = getPostageCost($width, $height, $postage);
$priceTotal = $price + $pricePostage;


// Format nicely, to two decimal places
$d_price = number_format($price, 2);
$d_pricePostage = number_format($pricePostage, 2);
$d_priceTotal = number_format($priceTotal, 2);


// Display price
$output =  "Your frame will cost £{$d_price} plus {$postage} postage of £{$d_pricePostage} giving a total price of £{$d_priceTotal}";
echo $output;

// Email price if an email address was provided
if (strlen($email) > 0) {
    if (mail($email, "Frame Price Estimator", wordwrap($output,70))) {
        echo "<br>Email sent";
    } else {
        echo "<br>Failed to send email :(";
    }
}

