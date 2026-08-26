<?php

$servername = "sql206.infinityfree.com";
$username = "if0_42753589";
$password = "Q48g3owX4VgouyW"; 
$database = "if0_42753589_oclaptop"; 

$sambungan = new mysqli($servername, $username, $password, $database);

if ($sambungan->connect_error) {
    die("Connection failed: " . $sambungan->connect_error);
} 
?>
