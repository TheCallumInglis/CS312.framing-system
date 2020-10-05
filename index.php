<?php

require("secrets.php");
require("database.php");
require("functions.php");

define("MIN_LENGTH", 0.2); // Meters
define("MAX_LENGTH", 2.0); // Meters

// Database credentials check
if (!defined("DATABASE") || strlen(DATABASE['HOST']) === 0) {
    echo "No database credentials supplied. Please include these in secrets.php and try again";
    exit();
}

if (isset($_POST['Submit'])) {
    // Retrieve form fields
    $units      = $_POST['f_units'];
    $postage    = $_POST['postage'];
    $email      = $_POST['email'];
    $opt_in     = isset($_POST['opt_in']);

    // Retrieve width & height of frame, convert to meters
    $width      = convertToMeters($_POST['f_width'], $units);
    $height     = convertToMeters($_POST['f_height'], $units);

    // Calculate frame price, postage price & total price
    $price          = getPrice($width, $height);
    $pricePostage   = getPostageCost($width, $height, $postage);
    $priceTotal     = $price + $pricePostage;

    // Format nicely, to two decimal places
    $d_price        = number_format($price, 2);
    $d_pricePostage = number_format($pricePostage, 2);
    $d_priceTotal   = number_format($priceTotal, 2);

    // Display price & email quote
    $output =  "Your frame will cost £{$d_price} plus {$postage} postage of £{$d_pricePostage} giving a total price of £{$d_priceTotal} <br>";

    // Email quote & Save in DB if client has opted in
    if ($opt_in) {
        // Only email if an email address was provided
        validateEmail($email);

        // Email; Save;
        emailQuote($email, $output);
        saveQuote($width, $height, $d_price, $d_pricePostage, $d_priceTotal, $email);
    }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Frame Price Estimator</title>
</head>
<body>
<h1>Frame Price Estimator</h1>
<div>
    <form action="index.php" method="POST" name="specification">
        <p>Frame of Size
            <input type="number" name="f_width" placeholder="Width..." step="any"> x
            <input type="number" name="f_height" placeholder="Height..." step="any">
            <select name="f_units">
                <option value="mm">mm</option>
                <option value="cm">cm</option>
                <option value="inch">inch</option>
            </select>
        </p>
        <p>
            Postage:
            <label><input type="radio" name="postage" value="standard" checked> Standard</label>
            <label><input type="radio" name="postage" value="rapid"> Rapid</label>
        </p>
        <p>
            <label>Email Address <input type="email" name="email" placeholder="me@uni.strath.ac.uk"></label>
            <label><input type="checkbox" name="opt_in"> Receive mail about my framing calculation</label>
        </p>
        <p><input type="submit" name="Submit"></p>
    </form>
    <hr>

    <?php if (isset($output)) { echo "<b>$output</b><hr>"; } ?>

    <a href="getrequests.php">Saved Quotes</a>
    <hr>
    &copy; <a href="https://calluminglis.com">Callum Inglis</a> - 3rd Year, MEng Computer Science, University of Strathclyde.
</div>
</body>
</html>