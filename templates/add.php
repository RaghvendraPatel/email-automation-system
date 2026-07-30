<?php

include "../config/database.php";

$message = "";

if(isset($_POST['save'])){

    $template_name = trim($_POST['template_name']);
    $subject = trim($_POST['subject']);
    $email_body = trim($_POST['email_body']);

    if($template_name=="" || $subject=="" || $email_body==""){

        $message="All fields are required.";

    }else{

        $sql="INSERT INTO templates(template_name,subject,email_body)
              VALUES('$template_name','$subject','$email_body')";

        if(mysqli_query($conn,$sql)){

            $message="Template Saved Successfully";

        }else{

            $message=mysqli_error($conn);

        }

    }

}

?>
<!DOCTYPE html>

<html>

<head>

<title>Add Template</title>

</head>

<body>

<h2>Create Email Template</h2>

<form method="POST">

Template Name

<br>

<input type="text" name="template_name">

<br><br>

Subject

<br>

<input type="text" name="subject">

<br><br>

Email Body

<br>

<textarea
name="email_body"
rows="10"
cols="60"></textarea>

<br><br>

<button
name="save">

Save Template

</button>

</form>

<p>

<?php echo $message; ?>

</p>

</body>

</html>