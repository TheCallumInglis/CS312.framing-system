<?php

function getTimestamp() {
    return date("Y-m-d H:i:s");
}

/* Establish Database Connection */
function getDBConn() {
    $conn = new mysqli(DATABASE['HOST'], DATABASE['USERNAME'], DATABASE['PASSWORD'], DATABASE['DB']);

    if ($conn->connect_error) {
        die("Failed to establish Database connection - " . $conn->connect_error);
    }

    return $conn;
}

/* Create table in DB if it doesn't already exist */
function initTable() {
    $conn = getDBConn();

    $create = $conn->prepare("
        CREATE TABLE IF NOT EXISTS`FRAMING_SYSTEM_QUOTE` (
          `QUOTE_ID`        int         NOT NULL    PRIMARY KEY AUTO_INCREMENT,
          `TIMESTAMP`       datetime    NOT NULL,
          `WIDTH`           double      NOT NULL,
          `HEIGHT`          double      NOT NULL,
          `PRICE_FRAME`     double      NOT NULL,
          `PRICE_POSTAGE`   double      NOT NULL,
          `PRICE_TOTAL`     double      NOT NULL,
          `EMAIL`           varchar(255)  NOT NULL
        )"
    );

    if (!$create->execute()) {
        die("Failed to create table in database - " . $create->error);
    }
}

/* Save quote to the database */
function saveQuote($width, $height, $d_price, $d_pricePostage, $d_priceTotal, $email) {
    initTable();

    $conn = getDBConn();

    // Prepare query
    $timestamp = getTimestamp();
    $insert = $conn->prepare("
        INSERT INTO FRAMING_SYSTEM_QUOTE (
            TIMESTAMP, WIDTH, HEIGHT, PRICE_FRAME, PRICE_POSTAGE, PRICE_TOTAL, EMAIL
        ) VALUES (?, ?, ?, ?, ?, ?, ?)");

    // Bind parameters
    $insert->bind_param(
        "sddddds",
        $timestamp, $width, $height, $d_price, $d_pricePostage, $d_priceTotal, $email);

    if (!$insert->execute()) {
        die("Failed to insert this record into the database - " . $insert->error);
    }
}

/* Retrieve quotes */
function getQuotes() {
    $conn = getDBConn();

    $select = $conn->prepare("SELECT * FROM FRAMING_SYSTEM_QUOTE");

    if (!$select->execute()) {
        die("Failed to select records from database - " . $select->error);
    }

    $result = $select->get_result()->fetch_all(MYSQLI_ASSOC);

    if (!$result) {
        die("There was an error selecting records from the database");
    }

    return $result;
}
