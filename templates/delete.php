<?php

include "../config/database.php";

$id = $_GET['id'];

$sql = "DELETE FROM templates WHERE id=$id";

if(mysqli_query($conn,$sql)){

    header("Location:list.php");
    exit();

}else{

    echo mysqli_error($conn);

}

?>