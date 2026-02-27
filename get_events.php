<?php
include "../config/db.php";

if(isset($_GET['year_id'])){

    $year_id = intval($_GET['year_id']);

    $query = mysqli_query($conn,"
        SELECT id, event_name 
        FROM events 
        WHERE year_id = '$year_id'
        ORDER BY id DESC
    ");

    echo "<option value=''>Select Event</option>";

    while($row = mysqli_fetch_assoc($query)){
        echo "<option value='".$row['id']."'>".$row['event_name']."</option>";
    }
}
?>