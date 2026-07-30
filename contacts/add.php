<?php
include "../config/database.php";

$message = "";

if(isset($_POST['save'])){

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    if($name=="" || $email==""){
        $message = "Name and Email are required";
    }else{

        $sql = "INSERT INTO contacts(name,email,phone)
                VALUES('$name','$email','$phone')";

        if(mysqli_query($conn,$sql)){
            $message="Contact Added Successfully";
            $name = "";
            $email = "";
            $phone = "";
        }else{
            $message="Error : ".mysqli_error($conn);
        }

    }
    

}



?>
<!DOCTYPE html>
<html>

<head>

<title>Add Contact</title>

</head>

<body>

<h2>Add Contact</h2>

<form method="POST">

Name

<br>

<input type="text" name="name">

<br><br>

Email

<br>

<input type="email" name="email">

<br><br>

Phone

<br>

<input type="text" name="phone">

<br><br>

<button type="submit" name="save">

Save Contact

</button>

</form>

<p>

<?php echo $message; ?>

</p>

</body>

</html>