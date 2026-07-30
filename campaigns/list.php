<?php

include "../config/database.php";

$sql = "SELECT campaigns.id,
               campaigns.campaign_name,
               campaigns.status,
               templates.template_name
        FROM campaigns
        INNER JOIN templates
        ON campaigns.template_id = templates.id";

$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>

<html>

<head>

<title>Campaign List</title>

</head>

<body>

<h2>Campaign List</h2>

<a href="create.php">Create Campaign</a>

<br><br>

<table border="1" cellpadding="10">

<tr>

<th>ID</th>
<th>Campaign Name</th>
<th>Template</th>
<th>Status</th>
<th>Action</th>

</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['campaign_name']; ?></td>

<td><?php echo $row['template_name']; ?></td>

<td><?php echo $row['status']; ?></td>

<td>

<a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>

|

<a href="delete.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Delete Campaign?')">

Delete

</a>

</td>

</tr>

<?php } ?>

</table>

</body>

</html>