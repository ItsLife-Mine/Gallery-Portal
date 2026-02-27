<?php 
include "../config/db.php";
include "../config/config.php";
?>

<link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/admin.css">

<div class="form-box">

<h2>Upload Images</h2>

<form method="post" enctype="multipart/form-data">

    <!-- YEAR DROPDOWN -->
    <div class="input-group-modern mb-3">
        <select id="year" class="form-select custom-select" required>
            <option value="">Select Year</option>
            <?php
            $years = mysqli_query($conn,"SELECT * FROM years ORDER BY year DESC");
            while($y=mysqli_fetch_assoc($years)){
                echo "<option value='{$y['id']}'>{$y['year']}</option>";
            }
            ?>
        </select>
    </div>

    <!-- EVENT DROPDOWN -->
    <div class="input-group-modern mb-3">
        <select name="event_id" id="event" class="form-select custom-select" required>
            <option value="">Select Event</option>
        </select>
    </div>

    <!-- FILE INPUT -->
    <div class="input-group-modern">
        <input type="file" 
               name="images[]" 
               multiple 
               required 
               accept="image/*"
               onchange="validateFiles(this)">
        <button type="submit" name="upload">Upload</button>
    </div>

    <p style="color:#ffc107; font-size:13px; margin-top:8px;">
        ⚠️ Maximum 20 images allowed per upload.
    </p>

</form>

<?php
if(isset($_POST['upload'])){

    if(empty($_POST['event_id'])){
        echo "<p style='color:red;'>Please select event</p>";
        exit;
    }

    /* 🔥 BACKEND LIMIT */
    if(count($_FILES['images']['name']) > 20){
        echo "<p style='color:red;'>Maximum 20 images allowed at once.</p>";
        exit;
    }

    $event_id = intval($_POST['event_id']);

    $q = mysqli_query($conn,"
        SELECT events.event_name, years.year
        FROM events
        JOIN years ON events.year_id = years.id
        WHERE events.id = $event_id
    ");

    if(mysqli_num_rows($q) == 0){
        echo "<p style='color:red;'>Invalid Event</p>";
        exit;
    }

    $data = mysqli_fetch_assoc($q);

    $year = $data['year'];
    $folder = __DIR__ . "/../assets/uploads/$year/event_$event_id/";
    
    if(!is_dir($folder)){
        mkdir($folder,0777,true);
    }

    $allowed = ['jpg','jpeg','png','webp','jfif'];
    $totalFiles = count($_FILES['images']['name']);
    $successCount = 0;

    for($i=0; $i<$totalFiles; $i++){

        if($_FILES['images']['error'][$i] != 0){
            continue;
        }

        $imgName = $_FILES['images']['name'][$i];
        $tmp = $_FILES['images']['tmp_name'][$i];

        $ext = strtolower(pathinfo($imgName, PATHINFO_EXTENSION));

        if(!in_array($ext,$allowed)){
            continue;
        }

        $newFileName = time() . "_" . rand(1000,9999) . "_" . $i . "." . $ext;
        $path = $folder . $newFileName;

        if(move_uploaded_file($tmp,$path)){

            mysqli_query($conn,"
                INSERT INTO images(event_id,file_name)
                VALUES('$event_id','$newFileName')
            ");

            $successCount++;
        }
    }

    echo "<p class='success'>$successCount Images Uploaded Successfully ✔</p>";
}
?>

</div>

<!-- AJAX SCRIPT -->
<script>
document.getElementById("year").addEventListener("change", function() {

    var yearId = this.value;

    if(yearId == ""){
        document.getElementById("event").innerHTML = 
            "<option value=''>Select Event</option>";
        return;
    }

    fetch("get_events.php?year_id=" + yearId)
    .then(response => response.text())
    .then(data => {
        document.getElementById("event").innerHTML = data;
    });

});

/* 🔥 FRONTEND LIMIT */
function validateFiles(input){
    if(input.files.length > 20){
        alert("You can upload maximum 20 images at a time.");
        input.value = "";
    }
}
</script>