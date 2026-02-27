<?php
include "../config/db.php";

if(isset($_POST['id']) && isset($_POST['year'])){

    $id = intval($_POST['id']);
    $year = mysqli_real_escape_string($conn, $_POST['year']);

    mysqli_query($conn, "UPDATE years SET year='$year' WHERE id='$id'");

    header("Location: manage_gallery.php?section=years");
    exit();
}else{
    echo "Invalid Request";
}
?>