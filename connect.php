<?php
$conn = new mysqli("localhost","root","","votingsystem");

if($conn->connect_error){
die("Connection Failed");
}
?>