<?php
$servername = "localhost";
$username = "root";
$password = "Jr0700nguru()</>";
$database = "watches_store";;

$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>