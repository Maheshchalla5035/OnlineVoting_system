<?php
session_start();
include 'connect.php';

$message="";

if(isset($_POST['login'])){

$voter_id=$_POST['voter_id'];
$aadhaar=$_POST['aadhaar_number'];
$phone=$_POST['phone_number'];
$lok=$_POST['lok_sabha'];

$sql="SELECT * FROM voters 
WHERE voter_id='$voter_id'
AND aadhaar_number='$aadhaar'
AND phone_number='$phone'
AND lok_sabha='$lok'";

$result=$conn->query($sql);

if($result && $result->num_rows>0){

$row=$result->fetch_assoc();

$_SESSION['aadhaar']=$row['aadhaar_number'];

header("Location: vote.php");
exit();

}else{

$message="❌ Invalid Details. Please check again.";

}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Secure Voter Login</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',sans-serif;
}

/* Animated Background */
body{
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(-45deg,#0f2027,#203a43,#2c5364,#1e3c72);
background-size:400% 400%;
animation:bgMove 10s ease infinite;
}

@keyframes bgMove{
0%{background-position:0% 50%;}
50%{background-position:100% 50%;}
100%{background-position:0% 50%;}
}

/* Glass Login Card */
.container{
width:400px;
padding:35px;
border-radius:15px;
background:rgba(255,255,255,0.15);
backdrop-filter:blur(12px);
box-shadow:0 8px 30px rgba(0,0,0,0.4);
text-align:center;
color:white;
}

/* Title */
h2{
margin-bottom:25px;
font-size:28px;
letter-spacing:1px;
}

/* Inputs */
input,select{
width:100%;
padding:12px;
margin:10px 0;
border:none;
border-radius:8px;
outline:none;
font-size:14px;
background:rgba(255,255,255,0.9);
transition:0.3s;
}

/* Input Focus Effect */
input:focus,select:focus{
transform:scale(1.03);
box-shadow:0 0 8px #00d4ff;
}

/* Button */
.vote-btn{
width:100%;
padding:13px;
margin-top:15px;
border:none;
border-radius:8px;
font-size:16px;
font-weight:bold;
cursor:pointer;
color:white;
background:linear-gradient(45deg,#ff512f,#dd2476);
transition:0.3s;
}

/* Button Hover */
.vote-btn:hover{
transform:scale(1.05);
background:linear-gradient(45deg,#dd2476,#ff512f);
box-shadow:0 5px 15px rgba(0,0,0,0.4);
}

/* Error Message */
p{
margin-top:15px;
font-weight:bold;
}

</style>

</head>

<body>

<div class="container">

<h2>🗳 Voter Login</h2>

<form method="POST">

<input type="text" name="voter_id" placeholder="Voter ID" required>

<input type="text" name="aadhaar_number" placeholder="Aadhaar Number" required>

<input type="text" name="phone_number" placeholder="Phone Number" required>

<select name="lok_sabha" required>

<option value="">Select Lok Sabha</option>
<option>Adilabad</option>
<option>Peddapalle</option>
<option>Karimnagar</option>
<option>Nizamabad</option>
<option>Zahirabad</option>
<option>Medak</option>
<option>Malkajgiri</option>
<option>Secunderabad</option>
<option>Hyderabad</option>
<option>Chevella</option>
<option>Mahbubnagar</option>
<option>Nagarkurnool</option>
<option>Nalgonda</option>
<option>Bhongir</option>
<option>Warangal</option>
<option>Mahabubabad</option>
<option>Khammam</option>

</select>

<button class="vote-btn" name="login">🔐 Login Securely</button>

</form>

<p style="color:#ffdddd;"><?php echo $message; ?></p>

</div>

</body>
</html>