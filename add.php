<?php
include 'conn.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tasks add</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
     <h1>Add task</h1>
            <div class="wrapper">
            <div class="form-wrapper">
                <form method="POST" action="action.php">
                <input type="text" name="name" placeholder="name" required><br><br>
                 <input type="text" name="task" placeholder="task name" required><br><br>
                 <textarea name="description" placeholder="description"></textarea><br><br>
                <input type="text" name="time" placeholder="day" required><br><br>
                <input type="submit" name="submit" value="add" class="btn-edit">
                 <a href="index.php" class="btn">Cancel</a>
            </form>
            </div>
            </div>
</body>
</html>