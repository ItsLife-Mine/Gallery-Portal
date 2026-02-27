<?php
include "../config/db.php";

if(isset($_GET['id'])){

    $id = intval($_GET['id']);

    // Pehle events delete
    mysqli_query($conn, "DELETE FROM events WHERE year_id='$id'");

    // Phir year delete
    mysqli_query($conn, "DELETE FROM years WHERE id='$id'");

    header("Location: manage_gallery.php?section=years");
    exit();

}else{
    echo "Invalid request";
}
?>