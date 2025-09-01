<?php
$host = 'localhost';
$db   = 'pythonTutor';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$project_url = 'http://localhost/tutor/';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset($charset);
?>