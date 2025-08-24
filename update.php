<!DOCTYPE html>
<html lang="en">
<?php
require_once "fd.php";
if(isset($_POST["amount"]) && isset($_POST["taxsaver"]) &&
isset($_POST["senior"]) && isset($_POST["accounttype"]) )
{

$amount = $_POST['amount'];
$taxsaver = $_POST['taxsaver'];
$senior = $_POST['senior'];
$accounttype = $_POST['accounttype'];
$year = $_POST['year'];
$month = $_POST['month'];
$day = $_POST['day'];
$interestpayout = $_POST['interestpayout'];
$maturityinstructions = $_POST['maturityinstructions'];
$investmentamount = $amount;
$totalTime = $year + ($month / 12) + ($day / 365);
$rate = 5.0;
$maturityamount = $amount * pow((1 + ($rate / 100)), $totalTime);
$sql = "UPDATE fixed SET `amount`= '$amount', `taxsaver`= '$taxsaver',
`senior`= '$senior', `accounttype`='$accounttype',
`year`='$year',`month`='$month',`day`= '$day',`interestpayout`=
'$interestpayout',`maturityinstructions`='$maturityinstructions' WHERE id=
".$_GET["id"];
if (mysqli_query($GLOBALS['db_pl_con'], $sql)) {
header("location: index.php");
} else {
echo "Something went wrong. Please try again later.";
}
}
?>
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Project</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<section>
<h1 style="text-align: center;margin: 50px 0;">Update Data</h1>
<div class="container">
<?php

require_once "fd.php";
$sql_query = "SELECT * FROM fixed WHERE id = ".$_GET["id"];
if ($result = $GLOBALS['db_pl_con'] ->query($sql_query)) {
while ($row = $result -> fetch_assoc()) {
$Id = $row['id'];
$amount = $row['amount'];
$taxsaver = $row['taxsaver'];
$senior = $row['senior'];
$accounttype = $row['accounttype'];
$year = $row['year'];
$month = $row['month'];
$day = $row['day'];
$interestpayout = $row['interestpayout'];
$maturityinstructions = $row['maturityinstructions'];
$investmentamount = $row['investmentamount'];
$rate = $row['rate'];
$time_period = $row['time_period'];
$maturityamount = $row['maturityamount'];
?>
<form action="update.php?id=<?php echo $Id; ?>&&amount=<?php echo
$amount; ?>" method="post">
<div class="row">
<div class="form-group col-lg-4">
<label for="">Investment Amount</label>
<input type="number" name="amount" id="amount"
class="form-control" value="<?php echo $amount ?>" required>
</div>
<!-- tax saver -->
<div class="form-group col-lg-4">
<label for="taxsaver" class="form-label ms-3"><small>Do you want to
open Tax Saver FD</small></label><br>
<input type="radio" name="taxsaver" value="<?php echo $taxsaver?>"
class="mx-2" required>YES
<input type="radio" name="taxsaver" value="<?php echo $taxsaver?>"
class="mx-2" required>NO
</div>
<!-- senior -->
<div class="form-group">
<label for="seniorcitizen" class="form-label ms-3"><small>Are you a
senior citizen?</small></label><br>
<input type="radio" name="senior"value="<?php echo $senior?>"
class="mx-2" required>YES

<input type="radio" name="senior" value="<?php echo $senior?>"
class="mx-2" required>NO
</div>
<!-- account -->
<div class="form-group">
<label for="accountType" class="label-form ms-3"><small>Account
Type</small></label><br>
<select name="accounttype" id="accountType" class="form-control"
required>
<option value="resident_indian" <?php if($accounttype ==
"resident_indian") {echo "selected"; } ?>>Resident Indian</option>
<option value="non_resident_indian" <?php if($accounttype ==
"non_resident_indian") {echo "selected"; } ?>>Non Resident Indian</option>
</select>
</div>
<!-- tenure -->
<div class="Tenure">
<h4>Tenure</h4>
<label for="number" class="label-form"><small>Enter a duration
between 7 days and 10 years</small></label><br>
<input type="number" name="year" min="0" id="years" max="10"
placeholder="3" class="mx-4 text-center" value="<?php echo $year?>" required>
<input type="number" name="month" min="0" id="months" max="11"
placeholder="5" class="mx-4 text-center" value="<?php echo $month?>" required>
<input type="number" name="day" min="0" id="days" max="30"
placeholder="0" class="text-center" value="<?php echo $day?>"required><br>
<span class="mx-4">Years</span>
<span class="mx-5">Months</span>
<span>Days</span>
</div>
<!-- interest payout -->
<div class="form-group">
<label for="atmaturity" class="label-form"><small>Interest
Payout</small></label><br>

<select name="interestpayout" id="interestPayout" class="form-
control" required>

<option value="">Select a Grade</option>
<option value="maturity" <?php if($interestpayout ==
"maturity"){echo "Selected";} ?> >At maturity</option>
<option value="quarterly" <?php if($interestpayout ==
"quarterly"){echo "Selected";} ?> >Quarterly</option>
<option value="monthly" <?php if($interestpayout ==
"monthly"){echo "Selected";} ?> >Monthly</option>
</select>

</div>
<!-- maturity instruction -->
<div class="form-group">
<label for="maturityInstructions"><small>Maturity
Instructions</small></label><br>
<select name="maturityinstructions" id="maturityInstructions"
class="form-control" required>
<option value="">Select a Grade</option>
<option value="credit_to_account" <?php if($maturityinstructions
== "credit_to_account"){echo "Selected";} ?> >Credit to Account</option>
<option value="renewPrincipal" <?php if($maturityinstructions ==
"renewPrincipal"){echo "Selected";} ?>>Renew Principal and Interest</option>
</select>
</div>
<br>

<input type="hidden" id="investmentamount" name="investmentamount">
<input type="hidden" id="rate" name="rate" value="0">
<input type="hidden" id="time_period" name="time_period">
<input type="hidden" id="maturityamount" name="maturityamount">

<br><br>

<button type="submit" name="submit" onclick="calculateFD()" class="bg-
primary text-white">Calculate</button>

</div>
</div>
</form>
<script>
function calculateFD() {

const amount = parseFloat(document.getElementById('amount').value);
const years = parseFloat(document.getElementById('years').value);
const months = parseFloat(document.getElementById('months').value);
const days = parseFloat(document.getElementById('days').value);
const rate = parseFloat(document.getElementById('rate').value);

const totalTime = years + (months / 12) + (days / 365);
const maturityAmount = amount * Math.pow((1 + rate / 100), totalTime);
// Update hidden input fields with calculated values
document.getElementById('investmentamount').value = amount.toFixed(2);
document.getElementById('rate').value = rate.toFixed(2);
document.getElementById('time_period').value = totalTime.toFixed(2);
document.getElementById('maturityamount').value =
maturityAmount.toFixed(2);

}
</script>
<?php
}
}
?>
</div>
</section>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"></script>


</body>

</html>