<?php 

$server = "localhost";
$user = "root";
$pass = "root";
$database = "kg_sentosa";

$conn = mysqli_connect($server, $user, $pass, $database);

if (!$conn) {
    die("<script>alert('Connection Failed.')</script>");
}

?>