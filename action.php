<?php
include 'conn.php';

if(isset($_POST['submit'])){
    $name=$_POST['name'];
    $task=$_POST['task'];
    $description=$_POST['description'];
    $time=$_POST['time'];

    mysqli_query($conn , "INSERT INTO store (name,task,description,time)
                             values('$name','$task','$description','$time')");
    header("location:index.php");
    exit;
}

if(isset($_POST['submit'])){
    $id=$_GET['id'];
    $task=$_POST['task'];
    $description=$_POST['description'];
    $time=$_POST['time'];

    mysqli_query($conn ,"UPDATE from store SET name='$name',task='$task',description='$description',time='$time' WHERE id=$id");
    header("location:index.php");
    exit;
}
if(isset($_GET['id'])){
    $id=$_GET['id'];
    mysqli_query($conn , "DELETE FROM store WHERE id=$id");
    header("location:index.php");
    exit;
}
?>