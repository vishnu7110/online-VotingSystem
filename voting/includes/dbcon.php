<?php
$host = "localhost";        // usually localhost
$user = "root";             // default XAMPP username
$password = "";             // default XAMPP password is empty
$database = "votingdb";     // replace with your actual database name

$con = mysqli_connect($host, $user, $password, $database);

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
