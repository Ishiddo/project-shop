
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
    width:300px;
    height: 200px;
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
    font-size: 30px;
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
    </style>
</head>
<body>
    <?php
   include 'connect.php';
    $id=$_GET['id'];
    $sql=mysqli_query($conn,"SELECT * from product");
    while ($row=mysqli_fetch_array($sql)) {
        $name=$row['ProductName'];
    }

    ?>
    <div class="iddo">
<form action="" method="post">
      <h4>Product</h4><br><br>
      <input type="text" name="proname" placeholder="Enter your product" VALUE="<?php echo $name ?> "><br><br>
      <div class="id">
      <input type="submit" name="submit">
      </div>
    </form>
    </div>
    <?php
    if (isset($_POST['submit'])) {
        $proname=$_POST['proname'];
        $sql2=mysqli_query($conn,"UPDATE Product SET ProductName='$proname' WHERE product.Productid='$id' ");
        if($sql2){
            echo "data updated ";
            header("location:product.php");
        }
    }
    
    
    ?>
    
</body>
</html>