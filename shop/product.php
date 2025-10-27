<?php
session_start();
if (!isset($_SESSION['UserName'])) {
    header('location:login.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HOME / Berwa Shop</title>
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
#data th{
    padding-top: 12px;
    padding-bottom: 12px;
    text-align: center;
    color: white;
    background-color: rgb(4, 48, 48);
}
#data{
    font-family: Arial, Helvetica, sans-serif;
  border-collapse:collapse;
  width: 80%;
  margin-top: 40px
}
#data td,#data th {
    border: 1px solid #ddd;
    padding: 8px;
}
#data button{
    text-decoration: none;
    font-family: 'Times New Roman', Times, serif;
    background-color: rgb(4, 48, 48);
    color: white;
    border-radius: 5px;
    width: 50px;
    border: none;
}
h3{
    color: black;
    text-shadow: 2px 2px;
    font-size: 30px;
    margin-left: 400px;
}
    </style>
</head>
<body>
    <a href="logout.php">Log Out</a>
    <h3>Welcome To Berwa Shop</h3>
    <div class="iddo">
    <form action="" method="post">
      <h4>Product</h4><br>
      <input type="text" name="proname" placeholder="Enter your product" require><br><br>
      <div class="id">
      <input type="submit" name="submit">
      </div>
    </form>
    </div>
    <center>
    <table id="data">
        <tr>
            <th >Product id</th>
            <th>Product name</th>
            <th colspan="4">action</th>
        </tr>
        <?php
        include 'connect.php';
        $sql1=mysqli_query($conn,"SELECT * FROM Product");
        while ($row=mysqli_fetch_array($sql1)) {
            $id=$row['Productid'];
            $name=$row['ProductName'];
            ?>
            <tr>
                <td><?php echo $id?></td>
                <td><?php echo $name?></td>
                <td> <a href="delete.php?id=<?php  echo $id?>"><button>delete</button></a> </td>
                <td> <a href="update.php?id=<?php  echo $id?>"><button>update</button></a> </td>
                <td> <a href="import.php?id=<?php  echo $id?>"><button>import</button></a> </td>
                <td> <a href="export.php?id=<?php  echo $id?>"><button>export</button></a> </td>
            </tr>





<?php
        }
        ?>
    </table>
</center>
</body>
</html>
<?php
include 'connect.php';
if(isset($_POST['submit'])){
    $name=$_POST['proname'];
    $sql=mysqli_query($conn,"INSERT INTO Product  VALUES ('','$name')" );
    if ($sql) {
        // echo "data inserted";
        header("refresh:1");
    } else {
        echo "not inserted";
    }
    
}

?>
