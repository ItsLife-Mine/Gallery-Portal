<?php
include "../config/db.php";

if(isset($_GET['id'])){

    $id = intval($_GET['id']);

    // Pehle images delete karo
    mysqli_query($conn, "DELETE FROM images WHERE event_id='$id'");

    // Phir event delete karo
    mysqli_query($conn, "DELETE FROM events WHERE id='$id'");

    header("Location: manage_gallery.php?section=events");
    exit();

}else{
    echo "Invalid request";
}
?>