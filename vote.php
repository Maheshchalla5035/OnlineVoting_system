<?php
session_start();
include 'connect.php';

/* Check login */

if(!isset($_SESSION['aadhaar'])){
header("Location: login.php");
exit();
}

$aadhaar=$_SESSION['aadhaar'];

/* Get voter details */

$voter_result=$conn->query("SELECT * FROM voters WHERE aadhaar_number='$aadhaar'");
$voter=$voter_result->fetch_assoc();

/* Check if voter already voted */

if($voter['has_voted']==1){
echo "<h2 style='color:red;text-align:center;'>⚠ You have already voted.</h2>";
exit();
}

$lok=$voter['lok_sabha'];

/* Get candidates of this constituency */

$candidates=$conn->query("SELECT * FROM candidates WHERE lok_sabha='$lok'");

/* Process vote */

if(isset($_POST['vote'])){

$candidate_id=$_POST['candidate'];

/* increase vote count */

$conn->query("UPDATE candidates 
SET votes=votes+1 
WHERE id='$candidate_id'");

/* mark voter as voted */

$conn->query("UPDATE voters 
SET has_voted=1, voted_candidate='$candidate_id'
WHERE aadhaar_number='$aadhaar'");

/* redirect to result page */

header("Location: result.php");
exit();

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Vote</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2>Vote for <?php echo $lok; ?> Lokshabha</h2>

<form method="POST">

<table>

<tr>
<th>Select</th>
<th>Symbol</th>
<th>Candidate</th>
<th>Party</th>
</tr>

<?php while($row=$candidates->fetch_assoc()){ ?>

<tr onclick="highlight(this)">

<td>
<input type="radio" name="candidate" value="<?php echo $row['id']; ?>" required>
</td>

<td>
<img src="symbols/<?php echo $row['symbol']; ?>" width="40">
</td>

<td><?php echo $row['candidate_name']; ?></td>

<td><?php echo $row['party_name']; ?></td>

</tr>

<?php } ?>

</table>

<br>

<button class="vote-btn" name="vote">Submit Vote</button>

</form>

</div>

<script>

function highlight(row){

let rows=document.querySelectorAll("tr");

rows.forEach(r=>r.classList.remove("blink"));

row.classList.add("blink");

}

</script>

</body>
</html> 
