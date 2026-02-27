<?php
include "../config/db.php";

if(!isset($_POST['id'])){
    echo "no_id";
    exit;
}

$id = intval($_POST['id']);

$q = mysqli_query($conn,"
    SELECT images.file_name, images.event_id, years.year
    FROM images
    JOIN events ON images.event_id = events.id
    JOIN years ON events.year_id = years.id
    WHERE images.id = $id
");

if(mysqli_num_rows($q) == 0){
    echo "not_found";
    exit;
}

$row = mysqli_fetch_assoc($q);

$year = $row['year'];
$event_id = $row['event_id'];

$path = "../assets/uploads/".$year."/event_".$event_id."/".$row['file_name'];

if(file_exists($path)){
    unlink($path);
}

mysqli_query($conn,"DELETE FROM images WHERE id = $id");

echo "success";
?>