<?php

global $db_server, $db_username, $db_password, $db_name;

$db_server = '127.0.0.1';
$db_username = 'root';
$db_password = '';
$db_name = 'result';

global $db_ob_con, $db_pl_con, $db_pdo_con;

/* MySQLi Object-Oriented*/
// Create connection
$db_ob_con = new mysqli($GLOBALS['db_server'], $GLOBALS['db_username'],
$GLOBALS['db_password']);

// Check connection
if ($GLOBALS['db_ob_con']->connect_error) {
die("MySQLi Object-Oriented - Database Connection Failed: " .
$GLOBALS['db_ob_con']->connect_error);
}
//echo "MySQLi Object-Oriented - Database Connected Successfully! ";

//echo "<br>";

/* MySQLi Procedural*/

// Create connection
$db_pl_con = mysqli_connect($GLOBALS['db_server'], $GLOBALS['db_username'],
$GLOBALS['db_password'], $GLOBALS['db_name']);

if (!$GLOBALS['db_pl_con'])
die("MySQLi Procedural - Database Connection failed: " .
mysqli_connect_error());

// echo "MySQLi Procedural" . " - " . "Database Connected Successfully!";

//echo "<br>";

/* PDO */

try {
$db_pdo_con = new PDO("mysql:host=$db_server;dbname=$db_name", $db_username,
$db_password);

$db_pdo_con = new PDO(
   "mysql:host=".$GLOBALS['db_server'].";dbname=".$GLOBALS['db_name']."",
   $GLOBALS['db_username'], 
   $GLOBALS['db_password']
);
// set the PDO error mode to exception
$db_pdo_con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
// echo "PDO - Database Connected Successfully!";
} catch (PDOException $e) {
echo "PDO - Database Connection Failed: " . $e->getMessage();
}

?>