<?php
session_start();

$db = new mysqli('localhost', 'root', '');
$dbname = 'securephpcaptive';
$db->query("CREATE DATABASE IF NOT EXISTS $dbname");
$db->select_db($dbname);

$db->query("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(32) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
)");
?>
