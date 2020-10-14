<?php

function addFormError($field, $error) {
    global $form_errors;
    $form_errors[$field] = $error;
}

function areFormErrors() {
    global $form_errors;
    return (sizeof($form_errors) > 0);
}

function getErrorStatus($field) {
    global $form_errors;
    if (isset($form_errors[$field])) {
        echo "<p class='error'><b>$field:</b> " . $form_errors[$field] . "</p>";
    }
}

/* Used to display non-error fields if form validation partially fails */
function getValue($field) {
    global $form_errors;
    return (isset($form_errors[$field]) || !(isset($_POST[$field])) ? "" : $_POST[$field]);
}

function validateEmail($email) {
    if (empty($email) || !(filter_var($email, FILTER_VALIDATE_EMAIL))) {
        $email = (empty($email) ? "(Nothing)" : $email);
        addFormError("email", "To receive mail you must provide a valid email address. You entered: {$email}");
    } else if (strlen($email) > 250) {
	$email = "";
	addFormError("email", "Your email address must be no longer than 250 characters");
    }
}

/* Ensure units selected are valid (i.e. user has not submitted bogus values by changing the select options) */
function validateUnits($currentUnits, $dict_units) {
    if (!array_key_exists($currentUnits, $dict_units)) {

        // Compose string of valid units
        $valid_units = "";
        foreach ($dict_units as $u => $k) { $valid_units .= $u . " "; }

        addFormError("f_units", "Invalid units provided, please try again. Valid units include: {$valid_units}");
        return 0;
    }

    return true;
}

/* Convert given units to meters, with error handling */
function convertToMeters($field, $length, $currentUnits) {

    // Conversion multiplier from {$currentUnits} to meters
    $dict_units = [
        "mm"    => 0.001,
        "cm"    => 0.01,
        "inch"  => 0.0254 // https://www.google.com/search?q=inch+to+meter
    ];

    // Valid measurement units check
    if (!validateUnits($currentUnits, $dict_units)) { return 0; }

    // Numeric, non-empty checks
    if (!is_numeric($length) || empty($length)) {
        $length = (empty($length) ? "(Nothing)" : $length);
        addFormError($field, "Length must be a non-empty, numeric value between " . MIN_LENGTH . " and " . MAX_LENGTH . " (equivalence) meters. You entered $length $currentUnits");
        return 0;
    }

    // Perform conversion
    $converted_length = $length * $dict_units[$currentUnits];

    // Ensure length is valid
    if ($converted_length < MIN_LENGTH || $converted_length > MAX_LENGTH) {
        addFormError($field, "Length must be a non-empty, numeric value between " . MIN_LENGTH . " and " . MAX_LENGTH . " (equivalence) meters. You entered $converted_length meters.");
        return 0;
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
            addFormError("postage", "Invalid postage provided, please try again. Valid postage includes: " . implode(", ", $valid_postage));
            return 0;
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
 * @return string Email sending status
 */
function emailQuote($email, $output) {
    $subject = "Frame Price Estimator";
    return (mail($email, $subject, wordwrap($output,70))) ? "Email Sent" : "Failed to send email :(";
}
