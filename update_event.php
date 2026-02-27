<?php
include "../config/db.php";

if(isset($_POST['id']) && isset($_POST['event_name'])){

    $id = intval($_POST['id']);
    $newName = mysqli_real_escape_string($conn, $_POST['event_name']);

    // Old details fetch
    $q = mysqli_query($conn,"
        SELECT events.*, years.year
        FROM events
        JOIN years ON events.year_id = years.id
        WHERE events.id = $id
    ");

    $row = mysqli_fetch_assoc($q);

    if(!$row){
        die("Event not found");
    }

    $year = $row['year'];
    $oldName = $row['event_name'];

    $oldFolder = "../assets/uploads/$year/$oldName/";
    $newFolder = "../assets/uploads/$year/$newName/";

    // Rename folder if exists
    if(is_dir($oldFolder)){
        rename($oldFolder, $newFolder);
    }

    // Update DB
    mysqli_query($conn,"UPDATE events SET event_name='$newName' WHERE id=$id");

    header("Location: manage_gallery.php?section=events");
    exit();

}else{
    die("Invalid Request");
}
?>