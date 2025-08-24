<?php
require_once "fd.php";
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
if (isset($_POST['submit'])) {
// Retrieve and validate POST data
$amount = $_POST['amount'] ;
$taxsaver = $_POST['taxsaver'] ;
$senior = $_POST['senior'] ;
$accounttype = $_POST['accounttype'] ;
$year = $_POST['year'];
$month = $_POST['month'];
$day = $_POST['day'];
$interestpayout = $_POST['interestpayout'];
$maturityinstructions = $_POST['maturityinstructions'];
// Use the amount as the investment amount
$investmentamount = $amount;
$totalTime = $year + ($month / 12) + ($day / 365);
$rate = 5.0; // Example fixed rate
$maturityamount = $amount * pow((1 + ($rate / 100)), $totalTime);
if ($amount && $taxsaver && $senior && $accounttype && $year && $month &&
$day && $interestpayout && $maturityinstructions) {
// Calculate values
// Prepare the SQL query
$sql = "INSERT INTO fixed (amount, taxsaver, senior, accounttype, year,
month, day, interestpayout, maturityinstructions, investmentamount, rate,
time_period, maturityamount)

VALUES ('$amount', '$taxsaver', '$senior', '$accounttype',
'$year', '$month', '$day', '$interestpayout', '$maturityinstructions',
'$investmentamount', '$rate', '$totalTime', '$maturityamount')";
// Execute the SQL query
if (mysqli_query($GLOBALS['db_pl_con'], $sql)) {
header("location: index.php");
} else {
echo "Something went wrong. Please try again later.";
}
} else {
echo "Total investment, withdrawal per month, return rate, and time
period cannot be empty!";
}
}
?>