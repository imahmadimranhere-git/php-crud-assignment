<?php
include "config.php";

$sql = "SELECT * FROM expense";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Expense CRUD</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f4f4f4;
            margin:40px;
        }
        .container{
            width:800px;
            margin:auto;
            background:white;
            padding:20px;
            border-radius:8px;
            box-shadow:0 0 10px lightgray;
        }
        h2{
            text-align:center;
        }
        .btn{
            display:inline-block;
            background:green;
            color:white;
            padding:10px 15px;
            text-decoration:none;
            border-radius:5px;
            margin-bottom:15px;
        }
        .btn:hover{
            background:darkgreen;
        }
        table{
            width:100%;
            border-collapse:collapse;
        }
        table th{
            background:#007BFF;
            color:white;
            padding:10px;
        }
        table td{
            padding:10px;
            text-align:center;
        }
        table tr:nth-child(even){
            background:#f2f2f2;
        }
        table tr:hover{
            background:#ddd;
        }
        .edit{
            color:blue;
            text-decoration:none;
            font-weight:bold;
        }
        .delete{
            color:red;
            text-decoration:none;
            font-weight:bold;
        }
        .edit:hover,
        .delete:hover{
            text-decoration:underline;
        }
    </style>
</head>
<body>
<div class="container">
<h2>Expense Records</h2>
<a href="create.php" class="btn">+ Add New Expense</a>
<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Expense</th>
    <th>Price</th>
    <th>Action</th>
</tr>
<?php
while($row = mysqli_fetch_array($result))
{
?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['expense']; ?></td>
    <td><?php echo $row['price']; ?></td>
    <td>
        <a class="edit" href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
        |
        <a class="delete" href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
    </td>
</tr>
<?php
}
?>
</table>
</div>
</body>
</html>