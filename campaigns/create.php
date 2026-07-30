<?php

include "../config/database.php";

$templateQuery = "SELECT id, template_name FROM templates";

$templateResult = mysqli_query($conn,$templateQuery);

$message = "";

if(isset($_POST['save'])){

    $campaign_name = trim($_POST['campaign_name']);
    $template_id = $_POST['template_id'];

    if($campaign_name=="" || $template_id==""){

        $message="All fields are required.";

    }else{

        $sql="INSERT INTO campaigns
              (campaign_name,template_id,status)
              VALUES
              ('$campaign_name','$template_id','Pending')";

        if(mysqli_query($conn,$sql)){

           $campaign_id = mysqli_insert_id($conn);

$contactQuery = "SELECT id FROM contacts WHERE status='active'";

$contactResult = mysqli_query($conn,$contactQuery);

while($contact = mysqli_fetch_assoc($contactResult)){

    $contact_id = $contact['id'];

    $queue = "INSERT INTO email_queue
              (campaign_id,contact_id,status)
              VALUES
              ('$campaign_id','$contact_id','Pending')";

    mysqli_query($conn,$queue);

}

$message = "Campaign Created Successfully";

        }else{

            $message=mysqli_error($conn);

        }

    }

}

?>
<!DOCTYPE html>

<html>

<head>

<title>Create Campaign</title>

</head>

<body>

<h2>Create Campaign</h2>

<form method="POST">

Campaign Name

<br>

<input
type="text"
name="campaign_name">

<br><br>

Select Template

<br>

<select name="template_id">

<option value="">Choose Template</option>

<?php

while($template=mysqli_fetch_assoc($templateResult)){

?>

<option value="<?php echo $template['id']; ?>">

<?php echo $template['template_name']; ?>

</option>

<?php

}

?>

</select>

<br><br>

<button name="save">

Create Campaign

</button>

</form>

<p>

<?php echo $message; ?>

</p>

</body>

</html>