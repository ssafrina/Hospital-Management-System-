<?php
require_once "database.php";

$name = "Arun";
$email = "staff@gmail.com";
$password = password_hash("staff123", PASSWORD_DEFAULT);
$role = "staff";

$sql = "INSERT INTO users (name, email, password, role)
        VALUES (?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $password, $role);

if (mysqli_stmt_execute($stmt)) {
    echo "Staff account created successfully!";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>