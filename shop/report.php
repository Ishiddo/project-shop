<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>weekly report</h1>
    <table>
        <tr>
            <th>product name</th>
            <th>product quantity</th>
            <th>product unit</th>
            <th>product totalprice</th>
            <th>product date</th>
        </tr>
        <?php
        include "connect.php";
        $monday = date('Y-m-d');
        echo"from $monday";
        $select = "SELECT product.ProductName,productin.* FROM product,productin WHERE
         product.Productid=productin.Productid AND date(productin.Date)='$monday'";
         $run = $conn -> query($select);
         if (mysqli_num_rows($run) > 0) {
            while ($row=mysqli_fetch_array($run)) {
                print_r($row);
            }
         }
         else {
            echo"no data found";
         }
        ?>
    </table>
</body>
</html>