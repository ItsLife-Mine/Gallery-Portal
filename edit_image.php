<?php include "../config/db.php"; 
$id=$_GET['id'];

if(isset($_POST['update'])){
    $event=$_POST['event'];
    mysqli_query($conn,"UPDATE images SET event_id=$event WHERE id=$id");
    header("Location: manage_gallery.php");
}
?>

<h3>Move Image to Another Event</h3>

<form method="post">
<select name="event" required>

<?php
$events=mysqli_query($conn,"
SELECT events.id, events.event_name, years.year
FROM events
JOIN years ON events.year_id=years.id
");

while($e=mysqli_fetch_assoc($events)){
echo "<option value='{$e['id']}'>{$e['year']} - {$e['event_name']}</option>";
}
?>

</select>

<br><br>
<button name="update">Update</button>
</form>
