<?php 
include "../config/db.php";
include "../config/config.php";
?>
<link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/admin.css">

<div class="form-box">

<h2>Add Event</h2>

<form method="post">

    <div class="input-group-modern" style="margin-bottom:15px;">
        <select name="year_id" class="form-select custom-select">
            <option value="">Select Year</option>
            <?php
            $years=mysqli_query($conn,"SELECT * FROM years ORDER BY year DESC");
            while($y=mysqli_fetch_assoc($years)){
                echo "<option value='{$y['id']}'>{$y['year']}</option>";
            }
            ?>
        </select>
    </div>

  <div class="input-group-modern" style="margin-bottom:15px;">
    <input type="text"
           name="event_name"
           placeholder="Enter Event Name (e.g. Convocation)"
           required>
</div>

<div class="input-group-modern" style="margin-bottom:15px;">
    <input type="text"
           name="more_link"
           placeholder="Optional: View More Pictures Link">
</div>

<div class="input-group-modern">
    <button type="submit" name="add_event">Add</button>
</div>

</form>

<?php
if(isset($_POST['add_event'])){
    $year=$_POST['year_id'];
    $event=$_POST['event_name'];
    $more_link = $_POST['more_link'] ?? '';

mysqli_query($conn,"
INSERT INTO events(year_id,event_name,more_link)
VALUES('$year','$event','$more_link')
");
    echo "<p class='success'>Event Added ✔</p>";
}
?>

</div>
