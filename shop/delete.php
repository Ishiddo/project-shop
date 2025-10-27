<?php
include 'connect.php';
$id=$_GET['id'];
$sql=mysqli_query($conn,"DELETE FROM product WHERE Productid='$id'");
if ($sql) {
    header("location:product.php");
}
?>
