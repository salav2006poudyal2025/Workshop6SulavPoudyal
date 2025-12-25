<?php
// Include database connection
include 'db.php';

// Get student ID from URL
$id = $_GET['id'];

// SQL query to delete student
$sql = "DELETE FROM students WHERE id = ?";
$stmt = $conn->prepare($sql);

// Execute delete query
$stmt->execute([$id]);

// Redirect back to main page
header("Location: index.php");
?>
