<?php

require("secrets.php");
require("database.php");
require("functions.php");

define("MIN_LENGTH", 0.2); // Meters
define("MAX_LENGTH", 2.0); // Meters

$form_errors = [];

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
    $width      = convertToMeters("f_width", $_POST['f_width'], $units);
    $height     = convertToMeters("f_height", $_POST['f_height'], $units);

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

        if (!areFormErrors()) {
            // Email; Save;
            $email_status = emailQuote($email, $output);
            saveQuote($width, $height, $d_price, $d_pricePostage, $d_priceTotal, $email);
        }
    }

    // Clear POST if there are no errors on the form
    if (!areFormErrors()) {
        $_POST = array();
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Frame Price Estimator</title>
    <style>.error { color: red; }</style>
</head>
<body>
<h1>Frame Price Estimator</h1>
<div>
    <form action="index.php" method="POST" name="specification">
        <p>Frame of Size
            <input type="text" name="f_width" placeholder="Width..." step="any" value="<?php echo getValue("f_width"); ?>"> x
            <input type="text" name="f_height" placeholder="Height..." step="any" value="<?php echo getValue("f_height"); ?>">
            <select name="f_units">
                <option value="mm" <?php echo (strcmp(getValue("f_units"), "mm") == 0) ? "selected" : ""; ?>>mm</option>
                <option value="cm" <?php echo (strcmp(getValue("f_units"), "cm") == 0) ? "selected" : ""; ?>>cm</option>
                <option value="inch" <?php echo (strcmp(getValue("f_units"), "inch") == 0) ? "selected" : ""; ?>>inch</option>
            </select>
            <?php getErrorStatus("f_width"); ?>
            <?php getErrorStatus("f_height"); ?>
            <?php getErrorStatus("f_units"); ?>
        </p>
        <p>
            Postage
            <label><input type="radio" name="postage" value="standard" checked> Standard</label>
            <label><input type="radio" name="postage" value="rapid" <?php echo (isset($_POST['postage']) && (strcmp($_POST['postage'], "rapid") == 0) ? " checked" : ""); ?>> Rapid</label>
            <?php getErrorStatus("postage"); ?>
        </p>
        <p>
            <label>Email Address <input type="text" name="email" placeholder="me@uni.strath.ac.uk" value="<?php echo getValue("email"); ?>"></label>
            <label><input type="checkbox" name="opt_in" <?php echo (isset($_POST['opt_in']) ? " checked" : "") ?>> Receive mail about my framing calculation</label>
            <?php getErrorStatus("email"); ?>
        </p>
        <p>
            <input type="submit" name="Submit">
            <input type="reset" value="Clear">
            <a href="index.php"><button>Reset</button></a>
        </p>
    </form>
    <hr>

    <?php
        if (isset($output) && !areFormErrors()) {
            echo "<b>$output</b><br>";
            if (isset($email_status)) { echo $email_status; };
            echo "<hr>";
        }
        if (areFormErrors()) {
            echo "<p class='error'>There are form errors, please review and try again</p><hr>";
        }
    ?>

    <a href="getrequests.php">Saved Quotes</a>
    <hr>
    &copy; <a href="https://calluminglis.com">Callum Inglis</a> - 3rd Year, MEng Computer Science, University of Strathclyde.
</div>
</body>
</html>