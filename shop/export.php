<?php
include 'connect.php';
$id=$_GET['id'];
$sql=mysqli_query($conn,"SELECT sum(Quantity) FROM productin where Productid='$id'");
$sql1=mysqli_query($conn,"SELECT sum(Quantity) FROM productout WHERE Productid='$id'");
$sql2=mysqli_query($conn,"SELECT ProductName FROM product where Productid='$id'");
while ($row=mysqli_fetch_array($sql)) {
    $imported=$row['sum(Quantity)'];
}
while ($run=mysqli_fetch_array($sql1)) {
    $exported=$run['sum(Quantity)'];
}
while ($ok=mysqli_fetch_array($sql2)) {
    $proname=$ok['ProductName'];
}
$remain=$imported - $exported;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
               .iddo{
    align-items: center;
    margin-left: 380px;
   
    text-align: center  ;
    background-color: whitesmoke;
    box-shadow: 4px 8px 8px grey;
    width:330px;
    height: 280px;
    border-radius: 10px;
    
}
.iddo input{
    width: 180px;
    height: 30px;
  
    text-align: center;
    outline: none;
    border: none;
    font-family: 'Times New Roman', Times, serif;
    border-bottom: 4px solid #000;
    color: #000;

   
}
.iddo h4{
    font-family: 'Times New Roman', Times, serif;
    font-size: 20px;
    margin-top: 12px;
    color: rgb(4, 48, 48);
  text-shadow: 6px 3px 3px #000000;
}
.id input{
    width: 120px;
    background-color: rgb(4, 48, 48);
    border-radius: 20px;
    color: white;
  text-shadow: 2px 2px 4px #000000;
}
a{
    text-decoration: none;
}
u{
    font-size: 14px;
}
    </style>
</head>
<body>
    <div class="iddo">
    <h4>Export Product [<?php echo $proname; ?>]</h4>
    <h5>the product are imported[<?php echo $remain ;?>]</h5>
    <h5><u><a href="product.php">Back To Home page</a></u></h5>
    <form action="" method="post">
        <input type="text" name="Quantity" placeholder="Enter Quntity of Product" required=""><br><br>
        <input type="text" name="price" placeholder="Enter Your Price" required=""><br><br>
        <div class="id">
        <input type="submit" name="submit">
        </div>
    </form>
    </div>
</body>
</html>
<?php

if (isset($_POST['submit'])) {
    $qty=$_POST['Quantity'];
    $price=$_POST['price'];
    $totalqty=$price *$qty;
    $insert=mysqli_query($conn,"INSERT INTO productout(Productid,Quantity,UniquePrice,TotalPrice) values('$id','$qty','$price','$totalqty')");
    if ($insert) {
        echo "product exported";
        header("refresh:2");
        

    } else {
       echo "wansazi ";
    }
}   