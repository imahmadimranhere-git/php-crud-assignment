<?php
include "config.php";

if(isset($_POST['save']))
{
    $name = $_POST['name'];
    $expense = $_POST['expense'];
    $price = $_POST['price'];

    $sql = "INSERT INTO expense (name, expense, price)
            VALUES ('$name', '$expense', '$price')";

    mysqli_query($conn, $sql);

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Expense</title>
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
            background:green;
            color:white;
            border:none;
            cursor:pointer;
        }
    </style>
</head>
<body>
<h2>Add Expense</h2>
<form method="POST">
    <label>Name</label><br>
    <input type="text" name="name" required><br>

    <label>Expense</label><br>
    <input type="text" name="expense" required><br>

    <label>Price</label><br>
    <input type="number" name="price" step="0.01" required><br>

    <button type="submit" name="save">Save</button>
</form>
<br>
<a href="index.php">Back</a>
</body>
</html>