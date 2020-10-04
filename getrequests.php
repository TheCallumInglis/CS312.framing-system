<?php

require("secrets.php");
require("database.php");

if (!defined("DATABASE") || strlen(DATABASE['HOST']) === 0) {
    echo "No database credentials supplied. Please include these in secrets.php and try again";
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Frame Price Estimator</title>

    <style>
        td,th {
            border: 1px solid black;
            padding: 5px;
            text-align: center;
        }
        table {
            border-collapse: collapse;
        }
    </style>
</head>
<body>
<h1>Saved Quotes</h1>
<div>
    <table>
        <thead>
            <tr>
                <th colspan="1"></th>
                <th colspan="2">Dimensions (m)</th>
                <th colspan="3">Price</th>
                <th colspan="1"></th>
            </tr>
            <tr>
                <th>Quote ID</th>
                <th>Width</th>
                <th>Height</th>
                <th>Frame</th>
                <th>Postage</th>
                <th>Total</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            <?php
                foreach (getQuotes() as $quote) {
                    echo "<tr>\n";
                    echo "<td>"  . $quote['QUOTE_ID']        . "</td>\n";
                    echo "<td>"  . $quote['WIDTH']           . "</td>\n";
                    echo "<td>"  . $quote['HEIGHT']          . "</td>\n";
                    echo "<td>£" . $quote['PRICE_FRAME']     . "</td>\n";
                    echo "<td>£" . $quote['PRICE_POSTAGE']   . "</td>\n";
                    echo "<td>£" . $quote['PRICE_TOTAL']     . "</td>\n";
                    echo "<td>"  . $quote['EMAIL']           . "</td>\n";
                    echo "</tr>\n";
                };
            ?>
        </tbody>
    </table>
    <hr>
    <a href="index.html">New Quote</a>
    <hr>
    &copy; <a href="https://calluminglis.com">Callum Inglis</a> - 3rd Year, MEng Computer Science, University of Strathclyde.
</div>
</body>
</html>


