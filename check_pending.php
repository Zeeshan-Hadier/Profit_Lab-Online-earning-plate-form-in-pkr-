<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "logedin_users";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get latest withdrawal ID where state is pending
$sql = "SELECT id FROM withdraw WHERE state='pending' ORDER BY id DESC LIMIT 1";
$res = $conn->query($sql);

if ($res && $row = $res->fetch_assoc()) {
    echo $row['id'];
} else {
    echo 0; // no pending withdrawals
}

$conn->close();
