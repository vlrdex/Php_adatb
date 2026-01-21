<?php
include "db_control.php";
session_start();
$sql="DELETE FROM Felhasznalo WHERE felhasznalonev= :user ";
$param=[':user'=>$_SESSION['user']];
db_query($sql,$param);

header("location:logout.php");
?>