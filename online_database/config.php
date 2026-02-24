<?php
// db_connection.php
$host = 'localhost';
$user = 'jogoprova_pritam';
$password = 'qdwDJf7qcbhUdfZMf8qP';
$dbname = 'jogoprova_ritish';

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
	
