<?php
include 'conn.php';
$id=$_GET['id'];
mysqli_query($conn,"DELETE from disk where id=$id");
header("location:index.php");
exit;
?>