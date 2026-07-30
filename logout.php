<?php
session_start();
include 'connect.php';

$aadhaar=$_SESSION['aadhaar'];

$conn->query("UPDATE voters 
SET login_status=0 
WHERE aadhaar_number='$aadhaar'");

session_destroy();

header("Location: login.php");
?>