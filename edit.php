<?php
include "config.php";

$id = $_GET['id'];
if(isset($_POST['update']))
{
    $name = $_POST['name'];
    $expense = $_POST['expense'];
    $price = $_POST['price'];

    $sql = "UPDATE expense
            SET name='$name',
                expense='$expense',
                price='$price'
            WHERE id='$id'";

    mysqli_query($conn, $sql);

    header("Location: index.php");
    exit();
}

$sql = "SELECT * FROM expense WHERE id='$id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Expense</title>
    <style>
        body{
            font-family: Arial;
            width: 400px;
            margin: auto;
            margin-top: 40px;
        }
        input{
            width:100%;
            padding:8px;
            margin-bottom:10px;
        }
        button{
            padding:10px 20px;
            background:blue;
            color:white;
            border:none;
            cursor:pointer;
        }
    </style>
</head>
<body>

<h2>Edit Expense</h2>
<form method="POST">
    <label>Name</label><br>
    <input type="text" name="name" value="<?php echo $row['name']; ?>" required><br>

    <label>Expense</label><br>
    <input type="text" name="expense" value="<?php echo $row['expense']; ?>" required><br>

    <label>Price</label><br>
    <input type="number" step="0.01" name="price" value="<?php echo $row['price']; ?>" required><br>

    <button type="submit" name="update">Update</button>
</form>
<br>
<a href="index.php">Back</a>
</body>
</html>