<?php
session_start();
include 'connect.php';

if(!isset($_SESSION['aadhaar'])){
header("Location: login.php");
exit();
}

$aadhaar=$_SESSION['aadhaar'];

$voter=$conn->query("SELECT * FROM voters WHERE aadhaar_number='$aadhaar'")->fetch_assoc();

$candidate_id=$voter['voted_candidate'];

$candidate=$conn->query("SELECT * FROM candidates WHERE id='$candidate_id'")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Vote Result</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial;
}

body{
background:linear-gradient(135deg,#1e3c72,#2a5298);
height:100vh;
display:flex;
justify-content:center;
align-items:center;
}

.container{
width:500px;
background:white;
padding:40px;
border-radius:10px;
text-align:center;
box-shadow:0 10px 25px rgba(0,0,0,0.3);
}

h2{
color:green;
margin-bottom:20px;
}

.vote-btn{
background:#e74c3c;
color:white;
border:none;
padding:12px 25px;
font-size:16px;
border-radius:6px;
cursor:pointer;
}

.vote-btn:hover{
background:#c0392b;
}

</style>

</head>

<body>

<div class="container">

<h2>✔ Your Vote Recorded Successfully</h2>

<br>

<h3>You voted for</h3>

<br>

<img src="symbols/<?php echo $candidate['symbol']; ?>" width="80">

<h2><?php echo $candidate['candidate_name']; ?></h2>

<h3><?php echo $candidate['party_name']; ?></h3>

<br>

<a href="logout.php">
<button class="vote-btn">Logout</button>
</a>

</div>

</body>
</html>