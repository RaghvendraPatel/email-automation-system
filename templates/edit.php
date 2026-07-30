<?php

include "../config/database.php";

$message = "";

$id = $_GET['id'];

// Update Template
if(isset($_POST['update'])){

    $template_name = trim($_POST['template_name']);
    $subject = trim($_POST['subject']);
    $email_body = trim($_POST['email_body']);

    if($template_name=="" || $subject=="" || $email_body==""){

        $message = "All fields are required.";

    }else{

        $update = "UPDATE templates
                   SET
                   template_name='$template_name',
                   subject='$subject',
                   email_body='$email_body'
                   WHERE id=$id";

        if(mysqli_query($conn,$update)){

            header("Location:list.php");
            exit();

        }else{

            $message = mysqli_error($conn);

        }

    }

}

// Fetch Existing Template
$sql = "SELECT * FROM templates WHERE id=$id";
$result = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Template</title>

</head>

<body>

<h2>Edit Template</h2>

<form method="POST">

Template Name

<br>

<input
type="text"
name="template_name"
value="<?php echo $row['template_name']; ?>">

<br><br>

Subject

<br>

<input
type="text"
name="subject"
value="<?php echo $row['subject']; ?>">

<br><br>

Email Body

<br>

<textarea
name="email_body"
rows="10"
cols="60"><?php echo $row['email_body']; ?></textarea>

<br><br>

<button
name="update">

Update Template

</button>

</form>

<p>

<?php echo $message; ?>

</p>

</body>

</html>