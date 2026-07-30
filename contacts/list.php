<?php
include "../config/database.php";

$sql = "SELECT * FROM contacts";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Contact List</title>
</head>

<body>

<h2>All Contacts</h2>

<table border="1" cellpadding="8">

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['phone']; ?></td>
    <td><?php echo $row['status']; ?></td>
 <td>
    <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>

    |

    <a href="delete.php?id=<?php echo $row['id']; ?>"
       onclick="return confirm('Are you sure you want to delete this contact?')">
       Delete
    </a>
</td>
</tr>

<?php } ?>

</table>

</body>
</html>