<?php
$conn = new mysqli("localhost", "root", "", "jollibee_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>