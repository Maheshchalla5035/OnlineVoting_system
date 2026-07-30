<?php
include 'connect.php';
?>

<!DOCTYPE html>
<html>
<head>

<title>Election Results</title>
<link rel="stylesheet" href="style.css">

<style>

.result-table{
width:100%;
margin-top:25px;
border-collapse:collapse;
background:#ffffff;
border-radius:8px;
overflow:hidden;
box-shadow:0 4px 12px rgba(0,0,0,0.1);
}

.result-table th{
background:linear-gradient(135deg,#4facfe,#00f2fe);
color:#fff;
padding:12px;
text-transform:uppercase;
letter-spacing:0.5px;
}

.result-table td{
padding:12px;
border-bottom:1px solid #eee;
text-align:center;
font-size:15px;
}

.result-table tr:hover{
background:#f6f9ff;
transition:0.3s;
}

/* Winner row style */

.winner{
background:linear-gradient(135deg,#fff9c4,#ffe082);
color:#b71c1c;
font-weight:bold;
font-size:16px;
border-left:5px solid #ff9800;
}

</style>
</head>

<body>

<div class="container">

<h1>🗳 Telangana Lok Sabha Election Results</h1>

<?php

$constituencies = $conn->query("SELECT DISTINCT lok_sabha FROM candidates");

while($const=$constituencies->fetch_assoc()){

$lok=$const['lok_sabha'];

echo "<h2>$lok Lok_Shaba</h2>";

$result=$conn->query("SELECT * FROM candidates 
WHERE lok_sabha='$lok'
ORDER BY votes DESC");

?>

<table class="result-table">

<tr>
<th>Symbol</th>
<th>Candidate</th>
<th>Party</th>
<th>Votes</th>
</tr>

<?php

$first=true;

while($row=$result->fetch_assoc()){

$class=$first ? "winner" : "";
$first=false;

?>

<tr class="<?php echo $class; ?>">

<td>
<img src="symbols/<?php echo $row['symbol']; ?>" width="40">
</td>

<td><?php echo $row['candidate_name']; ?></td>

<td><?php echo $row['party_name']; ?></td>

<td><?php echo $row['votes']; ?></td>

</tr>

<?php } ?>

</table>

<?php } ?>

</div>

</body>
</html>