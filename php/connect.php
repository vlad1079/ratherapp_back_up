<?php

$connect = mysqli_connect(
    "localhost",
    "root",
    "",
    "ratherapp"
);

if (!$connect) {
    die("Database connection error: " . mysqli_connect_error());
}
