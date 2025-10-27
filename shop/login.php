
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
    margin-top: 160px;
    text-align: center  ;
    background-color: whitesmoke;
    box-shadow: 4px 8px 8px grey;
    width: 420px;
    height: 370px;
    border-radius: 10px;
    
}
.iddo input{
    width: 350px;
    height: 30px;
    margin-top: 12px;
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
<body><form action="" method="post">
    <div class="iddo">
    <h4>Login</h4><br>
    <input type="text" placeholder="Enter Your user name" name="name"><br><br>
    <input type="password" placeholder="Enter Your password" name="pass"><br><br>
    <div class="id">
    <input type="submit" name="submit">
    </div>
    </form>
    </div>
</body>
</html>
<?php
session_start();

include 'connect.php';
if (isset($_POST['submit'])) {
   $name=$_POST['name']; 
   $pass=$_POST['pass'];
   $sql=mysqli_query($conn,"SELECT * FROM 	Shopkeeper WHERE UserName='$name' AND Password='$pass'");
   $count=mysqli_num_rows($sql);
   if ($count > 0) {
    $_SESSION['UserName']=$name;
    $_SESSION['Password']=$pass;
    header("location: product.php");
   }

   else{
    echo"<script>alert('Incorrect Username Or password'),location.href='login.php'</script>";
   }

}

?>