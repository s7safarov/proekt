<?php
$dbSetup = "mysql:host=localhost;dbname=gorilla;charset=utf8";
$dbName = "root";
$dbPass = "";
$dbErrMode = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION];
$conn = new PDO($dbSetup, $dbName, $dbPass, $dbErrMode);
?>