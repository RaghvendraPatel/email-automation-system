<?php

include "../config/database.php";

$id = $_GET['id'];

$sql = "DELETE FROM contacts WHERE id=$id";

if(mysqli_query($conn,$sql)){

    header("Location:list.php");

}else{

    echo mysqli_error($conn);

}

?>