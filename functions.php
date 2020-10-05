<?php

function lengthError($length = null) {
    echo "Length must be a non-empty, numeric value between " . MIN_LENGTH . " and " . MAX_LENGTH . " (equivalence) meters. <br>";

    if ($length != null) {
        echo "You entered {$length} meters. <br>";
    }

    // @TODO Implement post-back to form on error
    exit();
}

function validateEmail($email) {
    if (empty($email) || !(filter_var($email, FILTER_VALIDATE_EMAIL))) {
        echo "To receive mail you must provide a valid email address. <br>You entered: {$email} <br>";
        exit();
    }
}

/* Convert given units to meters, with error handling */
function convertToMeters($length, $currentUnits) {

    if (!is_numeric($length) || empty($length)) {
        lengthError();
    }

    // Conversion multiplier from {$currentUnits} to meters
    $dict_units = [
        "mm"    => 0.001,
        "cm"    => 0.01,
        "inch"  => 0.0254 // https://www.google.com/search?q=inch+to+meter
    ];

    // Ensure units selected are valid (i.e. user has not submitted bogus values by changing the select options)
    if (!array_key_exists($currentUnits, $dict_units)) {

        // Compose string of valid units
        $valid_units = "";
        foreach ($dict_units as $u => $k) { $valid_units .= $u . " "; }

        echo "Invalid units provided, please try again. Valid units include: {$valid_units} <br>";
        exit();
    }

    // Perform conversion
    $converted_length = $length * $dict_units[$currentUnits];

    // Ensure length is valid
    if ($converted_length < MIN_LENGTH || $converted_length > MAX_LENGTH) {
        lengthError($converted_length);
    }

    return $converted_length;
}

/* Area = width * height */
function getArea($width, $height) {
    return $width * $height;
}

/** Calculate postage cost, where L is the longest edge
 *  Standard = 3L+4
 *  Rapid    = 4L+8
 *
 * @param $width double Width of frame in meters
 * @param $height double Height of frame in meters
 * @param $postage string Postage option chosen
 * @return float|int|null Postage cost (£)
 */
function getPostageCost($width, $height, $postage) {
    $valid_postage = ["standard", "rapid"]; // Valid postage types

    $l = max($width, $height); // Longest edge

    switch ($postage) {
        case "standard":
            $postage = (3*$l) + 8;
            break;

        case "rapid":
            $postage = (4*$l) + 8;
            break;

        default:
            echo "Invalid postage provided, please try again. Valid postage includes: " . implode(", ", $valid_postage) . " <br>";
            exit();
    }

    return $postage;
}

/**
 * Price = A^2 + 90A + 5
 * @param $width double Frame width in meters
 * @param $height double Frame height in meters
 * @return float|int Price of frame (£)
 */
function getPrice($width, $height) {
    $area = getArea($width, $height);
    return ($area * $area) + (90 * $area) + 5;
}

/**
 * Send quote to client by email, if an email address was provided
 *
 * @param $email string Client email address
 * @param $output string Quote
 */
function emailQuote($email, $output) {
    $subject = "Frame Price Estimator";

    if (mail($email, $subject, wordwrap($output,70))) {
        echo "<br>Email sent";
        return;
    }

    echo "<br>Failed to send email :(";
}