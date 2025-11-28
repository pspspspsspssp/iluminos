<?php

$servername = "localhost";
$username = "root";
$password = "";
$bdname = "db";

$conn = mysqli_connect($servername, $username, $password, $bdname);
if (mysqli_connect_errno()) {
    die("Connaction Fialed". mysqli_connect_error());
} else{
    "Успех";
} ?>