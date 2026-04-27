<?php
include 'conn.php';
$id=$_GET['id'];
$query=mysqli_query($conn,"SELECT * from store where id=$id");
$user=mysqli_fetch_assoc($query)
header("location:action.php")
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tasks edit</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
     <h1>Add task</h1>
            <div class="wrapper">
            <div class="form-wrapper">
                <form method="POST" action="action.php" id=<?$id?>
                <input type="text" name="name" placeholder="name" value="<?= $user['name']?>"required><br><br>
                 <input type="text" name="task" placeholder="task name" value=" <?=  $user['task']?>" required><br><br>
                 <textarea name="description" placeholder="description" value=" <?=  $user['description']?>" required></textarea><br><br>
                <input type="text" name="time" placeholder="day" value="<?= $user['time']?>" required><br><br>
                <input type="submit" name="update" value="update">
            </form>
            </div>
            </div>
</body>
</html>