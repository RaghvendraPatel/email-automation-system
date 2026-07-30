<?php

include "../config/database.php";

$id = $_GET['id'];
if(isset($_POST['update'])){

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    $update = "UPDATE contacts
               SET
               name='$name',
               email='$email',
               phone='$phone'
               WHERE id=$id";

    if(mysqli_query($conn,$update)){

      
         header("Location:list.php");

        exit();

    }else{

        echo mysqli_error($conn);

    }

}

$sql = "SELECT * FROM contacts WHERE id=$id";

$result = mysqli_query($conn,$sql);

$row = mysqli_fetch_assoc($result);

?>
<!DOCTYPE html>

<html>

<head>

<title>Edit Contact</title>

</head>

<body>

<h2>Edit Contact</h2>

<form method="POST">

Name

<br>

<input
type="text"
name="name"
value="<?php echo $row['name']; ?>">

<br><br>

Email

<br>

<input
type="email"
name="email"
value="<?php echo $row['email']; ?>">

<br><br>

Phone

<br>

<input
type="text"
name="phone"
value="<?php echo $row['phone']; ?>">

<br><br>

<button name="update">

Update Contact

</button>

</form>

</body>

</html>