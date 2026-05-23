<?php
include 'db.php';

if(isset($_POST['add'])){
    $task = $_POST['task'];

    mysqli_query($conn, "INSERT INTO tasks(task)
    VALUES('$task')");
}

if(isset($_GET['delete'])){
    $id = $_GET['delete'];

    mysqli_query($conn, "DELETE FROM tasks
    WHERE id=$id");
}

$result = mysqli_query($conn, "SELECT * FROM tasks");
?>

<!DOCTYPE html>
<html>
<head>
    <title>To-Do List App</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>

<h1>To-Do List Web Application</h1>

<form method="POST">
    <input type="text" name="task" required>
    <button type="submit" name="add">Add Task</button>
</form>

<br>

<ul>
<?php while($row = mysqli_fetch_assoc($result)) { ?>
    <li>
        <?php echo $row['task']; ?>

        <a href="?delete=<?php echo $row['id']; ?>">
            Delete
        </a>
    </li>
<?php } ?>
</ul>

</body>
</html>