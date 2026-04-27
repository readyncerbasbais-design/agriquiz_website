<?php

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "agriquiz";

$conn = new mysqli($host, $user, $pass, $dbname);

if($conn===false){
    die("connection error");
}