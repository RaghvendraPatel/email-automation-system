<?php

include "../config/database.php";

$sql = "SELECT * FROM templates";

$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>

<html>

<head>

<title>Template List</title>

</head>

<body>

<h2>Email Templates</h2>

<a href="add.php">Add Template</a>

<br><br>

<table border="1" cellpadding="10">

<tr>

<th>ID</th>

<th>Template Name</th>

<th>Subject</th>

<th>Action</th>

</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['template_name']; ?></td>

<td><?php echo $row['subject']; ?></td>

<td>

<a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>

|

<a href="delete.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Delete Template?')">

Delete

</a>

</td>

</tr>

<?php } ?>

</table>

</body>

</html>