<?php

include "../config/database.php";

$message = "";

$id = $_GET['id'];

// Fetch campaign details
$sql = "SELECT * FROM campaigns WHERE id=$id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

// Fetch all templates
$templateQuery = "SELECT id, template_name FROM templates";
$templateResult = mysqli_query($conn, $templateQuery);

// Update campaign
if(isset($_POST['update'])){

    $campaign_name = trim($_POST['campaign_name']);
    $template_id = $_POST['template_id'];

    if($campaign_name == "" || $template_id == ""){

        $message = "All fields are required.";

    }else{

        $update = "UPDATE campaigns
                   SET campaign_name='$campaign_name',
                       template_id='$template_id'
                   WHERE id=$id";

        if(mysqli_query($conn, $update)){

            header("Location:list.php");
            exit();

        }else{

            $message = mysqli_error($conn);

        }

    }

}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Campaign</title>
</head>

<body>

<h2>Edit Campaign</h2>

<form method="POST">

Campaign Name

<br>

<input
type="text"
name="campaign_name"
value="<?php echo $row['campaign_name']; ?>">

<br><br>

Select Template

<br>

<select name="template_id">

<option value="">Choose Template</option>

<?php while($template = mysqli_fetch_assoc($templateResult)){ ?>

<option
value="<?php echo $template['id']; ?>"

<?php
if($template['id'] == $row['template_id']){
    echo "selected";
}
?>

>

<?php echo $template['template_name']; ?>

</option>

<?php } ?>

</select>

<br><br>

<button name="update">

Update Campaign

</button>

</form>

<p>

<?php echo $message; ?>

</p>

</body>

</html>