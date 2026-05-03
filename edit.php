<?php
include 'conn.php';
$id=$_GET['id'];
$query=mysqli_query($conn,"SELECT * from disk");
$user=mysqli_fetch_assoc($query)
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit user</title>
  <link rel="stylesheet" href="style.css">
   <style>
          .wrapper{
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    background: #f2f2f2;

}
.form-wrapper{
    background: #fff;
    width: 700px;
    padding: 40px 40px 50px;
    border-radius: 10px;
}
.form-wrapper h1{
    text-align: center;
}
input ,textarea{
    width: 100%;
    margin: 12px 0;
    padding: 12px;
    border: 2px solid #ddd;
    outline: none;
    border-radius: 6px;
    font-size: 16px;
}
textarea{
    height: 150px;
    resize:none;
}
    </style>
</head>
<body>
   <div class="wrapper">
        <div class="form-wrapper">
            <h1>Edit User</h1>
            <form method="POST" action="action.php" id=<?$id?>>
                <input type="text" name="name" placeholder="name" value="<?= $user['name']?>" required><br><br>
                 <input type="email" name="email" placeholder="email" value="<?= $user['email']?>" required><br><br>
                  <input type="phone" name="phone" placeholder="phone" value="<?= $user['phone']?>" required><br><br>
                   <textarea name="address" placeholder="address" value="<?= $user['address']?>"></textarea><br><br>
                <input type="submit" name="submit" value="update" class="btn-edit"><br><br>
                <a href="index.php" class="btn-edit">Cancel</a>
            </form>
        </div>
    </div> 
</body>
</html>