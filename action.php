<?php
include 'conn.php';
if(isset($_POST['submit'])){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $phone=$_POST['phone'];
    $address=$_POST['address'];
    mysqli_query($conn,"INSERT INTO DISK(name,email,phone,address) values('$name','$email','$phone','$address')");
}header("location:index.php");
exit;
?>

<?php
if(isset($_POST['submit'])){
    $id=$_GET['id'];
    $email=$_POST['email'];
    $phone=$_POST['phone'];
    $address=$_POST['address'];
    mysqli_query($conn,"UPDATE FROM disk SET name='$name',email='$email',phone='$phone',address='$address' ");
}header("location:index.php");
exit;
?>
<?php
if(isset($_GET['id'])){
    $id=$_GET['id'];
   mysqli_query($conn,"delete from disk where id=$id");
}header("location:index.php");
exit;
?>