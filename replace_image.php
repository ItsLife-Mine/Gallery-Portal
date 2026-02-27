<?php
include "../config/db.php";

if(isset($_POST['id']) && isset($_FILES['image']) && $_FILES['image']['error'] == 0){

    $id = intval($_POST['id']);

    // Fetch image + event info
    $q = mysqli_query($conn,"
        SELECT images.*, events.id as event_id, years.year
        FROM images
        JOIN events ON images.event_id = events.id
        JOIN years ON events.year_id = years.id
        WHERE images.id = $id
    ");

    $row = mysqli_fetch_assoc($q);

    if(!$row){
        die("Image not found");
    }

    $year = $row['year'];
    $event_id = $row['event_id'];

    // ✅ Correct new folder structure
    $targetDir = "../assets/uploads/".$year."/event_".$event_id."/";

    if(!is_dir($targetDir)){
        die("Folder not found: ".$targetDir);
    }

    $oldPath = $targetDir.$row['file_name'];

    // New file name
    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $fileName = time().'_'.rand(1000,9999).'.'.$ext;
    $tmpName  = $_FILES['image']['tmp_name'];

    // Delete old file
    if(file_exists($oldPath)){
        unlink($oldPath);
    }

    // Move new file
    if(move_uploaded_file($tmpName, $targetDir.$fileName)){

        mysqli_query($conn,"
            UPDATE images 
            SET file_name = '$fileName' 
            WHERE id = $id
        ");

        header("Location: manage_gallery.php?section=images");
        exit();

    } else {
        die("File upload failed");
    }

}else{
    die("Invalid Request");
}
?>