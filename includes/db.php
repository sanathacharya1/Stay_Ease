<?php

$host = "localhost";
$user = "root";
$password = "";
$dbname = "stayease";

$conn = mysqli_connect($host,$user,$password,$dbname);

if(!$conn){
    die("Database Connection Failed");
}

?>