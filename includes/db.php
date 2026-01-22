<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection file
$host = "localhost";
$user = "root";
$pass = "";
$db   = "form_builder";

// Create connection
$conn = new mysqli($host, $user, $pass, $db, 3306);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to UTF-8
$conn->set_charset("utf8");
