<?php
require_once "fd.php";
$id = $_GET["id"];
$query = "DELETE FROM fixed WHERE id = '$id'";
if (mysqli_query($GLOBALS['db_pl_con'], $query)) {
header("location: index.php");
} else {
echo "Something went wrong. Please try again later.";
}
?>