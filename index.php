<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Deposit Calculator</title>
<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
rel="stylesheet" integrity="sha384-
EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC"
crossorigin="anonymous">
<style>
form {
padding: 4px;
border-radius: 3px;
}
label{
color:darkblue;
}
input{
color:blue;
}
span{
color:blue;
}
#years, #months, #days {
width: 50px;
border-radius: 5px;
}
#months {
margin-left: 25px;
}
#days {
margin-left: 25px;
}
.amount {
background-color: rgb(170, 16, 170);
}
button{
border-color: aliceblue;
border-radius: 3%;
border-width: 7%;
border-style: solid;

}
</style>
</head>
<body>
<section>
<div class="container">
<form method="post" action="add.php">
<h1 class="text-center text-danger">Fixed Deposit</h1>
<!-- Investment Amount -->
<div class="form-group">
<label for="investment" class="label-form">Investment Amount</label>
<input type="number" class="form-control" id="amount" name="amount"
placeholder="&#8377 10,000" required>
</div>
<!-- tax saver -->
<div class="form-group">
<label for="taxsaver" class="form-label ms-2">Do you want to open Tax
Saver FD</label><br>
<input type="radio" name="taxsaver" value="yes" class="mx-2"
required>YES
<input type="radio" name="taxsaver" value="no" class="mx-2"
required>NO
</div>
<!-- senior -->
<div class="form-group">
<label for="seniorcitizen" class="form-label ms-2">Are you a senior
citizen?</label><br>
<input type="radio" name="senior" value="yes" class="mx-2"
required>YES
<input type="radio" name="senior" value="no" class="mx-2" required>NO
</div>
<!-- account -->
<div class="form-group">
<label for="accountType" class="label-form ms-3">Account
Type</label><br>
<select name="accounttype" id="accountType" class="form-control"
required>
<option value="">Select a Grade</option>
<option value="resident Indian">Resident Indian</option>
<option value="Non-Resident Indian">Non Resident Indian</option>
</select>
</div>
<!-- tenure -->

<div class="Tenure">
<h4>Tenure</h4>
<label for="number" class="label-form">Enter a duration between 7
days and 10 years</label><br>
<input type="number" name="year" min="0" id="years" max="10"
placeholder="3" class="mx-4 text-center" required>
<input type="number" name="month" min="0" id="months" max="11"
placeholder="5" class="mx-4 text-center" required>
<input type="number" name="day" min="0" id="days" max="30"
placeholder="0" class="text-center" required><br>
<span class="mx-4">Years</span>
<span class="mx-5">Months</span>
<span>Days</span>
</div>
<!-- interest payout -->
<div class="form-group">
<label for="atmaturity" class="label-form">Interest
Payout</label><br>

<select name="interestpayout" id="interestPayout" class="form-
control" required>

<option value="">Select a Grade</option>
<option value="At maturity">At maturity</option>
<option value="Quarterly">Quarterly</option>
<option value="Monthly">Monthly</option>
</select>
</div>
<!-- maturity instruction -->
<div class="form-group">
<label for="maturityInstructions">Maturity Instructions</label><br>
<select name="maturityinstructions" id="maturityInstructions"
class="form-control" required>
<option value="">Select a Grade</option>
<option value="credit to account">Credit to Account</option>
<option value="renewPrincipal">Renew Principal and
Interest</option>
</select>
</div>
<br>
<div class="amount text-center text-white rounded">
<p>Investment Amount</p>
<p>Rate</p>
<p>Time Period</p>
<p>Maturity Amount</p>
</div>

<input type="hidden" id="investmentamount" name="investmentamount">
<input type="hidden" id="rate" name="rate" value="0"> <!-- Set a default
rate or update as needed -->
<input type="hidden" id="time_period" name="time_period">
<input type="hidden" id="maturityamount" name="maturityamount">

<button type="submit" name="submit" class="bg-primary text-
white"onclick="calculateFD()">submit</button>

</form>
<script>
function calculateFD() {
// event.preventDefault();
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
</div>
</section>
<section>
<div class="container">
<table class="table table-dark">
<thead>

<tr>
<th scope="col">Id</th>
<th scope="col">Amount</th>
<th scope="col">Tax Saver</th>
<th scope="col">Senior</th>
<th scope="col">Account Type</th>
<th scope="col">Year</th>
<th scope="col">Month</th>
<th scope="col">Day</th>
<th scope="col">Interest Payout</th>
<th scope="col">Maturity Instructions</th>
<th scope="col">Investmentamount</th>
<th scope="col">Rate</th>
<th scope="col">Time period</th>
<th scope="col">Maturityamount</th>
<th scope="col">Edit</th>
<th scope="col">Delete</th>
</tr>
</thead>
<tbody>
<?php
require_once "fd.php";
$sql_query = "SELECT * FROM fixed";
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

<tr class="trow">
<td><?php echo $Id; ?></td>

<td><?php echo $amount; ?></td>
<td><?php echo $taxsaver; ?></td>
<td><?php echo $senior; ?></td>
<td><?php echo $accounttype; ?></td>
<td><?php echo $year; ?></td>
<td><?php echo $month; ?></td>
<td><?php echo $day; ?></td>
<td><?php echo $interestpayout; ?></td>
<td><?php echo $maturityinstructions; ?></td>
<td><?php echo $investmentamount; ?></td>
<td><?php echo $rate; ?></td>
<td><?php echo $time_period; ?></td>
<td><?php echo $maturityamount; ?></td>
<td><a href="update.php?id=<?php echo
$Id; ?>&&amount=<?php echo $amount; ?>" class="btn btn-primary">Edit</a></td>
<td><a href="delete.php?id=<?php echo
$Id; ?>&&amount=<?php echo $amount; ?>" class="btn btn-danger">Delete</a></td>
</tr>

<?php

}
}
?>
</tbody>
</table>
</div>
</section>
</body>
<script
src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"
integrity="sha384-
IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p"
crossorigin="anonymous"></script>
<script
src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"
integrity="sha384-
cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF"
crossorigin="anonymous"></script>

</html>