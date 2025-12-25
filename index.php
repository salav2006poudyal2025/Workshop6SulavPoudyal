<?php
// Include database connection
include 'db.php';

// Check if form is submitted
if (isset($_POST['add_student'])) {

    // SQL query using prepared statement
    $sql = "INSERT INTO students (name, email, course) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);

    // Execute query with user input
    $stmt->execute([
        $_POST['name'],
        $_POST['email'],
        $_POST['course']
    ]);
}

// Fetch all students from database
$stmt = $conn->prepare("SELECT * FROM students");
$stmt->execute();
$students = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>
</head>
<body>

<!-- CREATE FORM -->
<h2>Add Student</h2>
<form method="POST">
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Course: <input type="text" name="course" required><br><br>
    <button type="submit" name="add_student">Add Student</button>
</form>

<hr>

<!-- READ TABLE -->
<h2>Student Records</h2>
<table border ="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Course</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($students as $student) { ?>
    <tr>
        <td><?= $student['id'] ?></td>
        <td><?= $student['name'] ?></td>
        <td><?= $student['email'] ?></td>
        <td><?= $student['course'] ?></td>
        <td>
            <!-- UPDATE button -->
            <a href="edit.php?id=<?= $student['id'] ?>">Edit</a> |
            
            <!-- DELETE button -->
            <a href="delete.php?id=<?= $student['id'] ?>"
               onclick="return confirm('Are you sure?')">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
