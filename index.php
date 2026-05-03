<?php
include 'conn.php';
$query=mysqli_query($conn,"select * from store");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>submission task</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="div-container">
            <h1>Add task</h1>
            <a href="add.php">add task now</a>
            <table>
                <tr>
                    <th>No.</th>
                    <th>Name</th>
                     <th>Task</th>
                      <th>Description</th>
                       <th>Day</th>
                       <th>Action</th>
                </tr>
              <?php
$name = 1;
while($user = mysqli_fetch_assoc($query)):
?>
<tr>
    <td><?php echo $name++; ?></td>
    <td><?php echo $user['name']; ?></td>
    <td><?php echo $user['task']; ?></td>
     <td><?php echo $user['description']; ?></td>
    <td><?php echo $user['time']; ?></td>
    <td>
        <a href="edit.php?id=<?php echo $user['id']; ?>" class="btn-edit">Edit</a>
        <a href="delete.php?id=<?php echo $user['id']; ?>" class="btn-delete" onclick ="return confirm('are you sure to delete')">Delete</a>
    </td>
</tr>
<?php endwhile; ?>

                </tr>
            </table>
        </div>
    </div>
</body>
</html>