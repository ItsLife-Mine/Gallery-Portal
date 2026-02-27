<?php include "../config/db.php"; ?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Gallery</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.container-box{
    background:white;
    padding:25px;
    border-radius:12px;
    margin-top:20px;
}
.top-buttons a{
    margin-right:10px;
}
img.preview{
    height:70px;
    border-radius:8px;
}

.image-row{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:20px;
    padding:15px;
    border-bottom:1px solid #eee;
}

.image-left{
    width:90px;
}

.preview{
    width:80px;
    height:80px;
    object-fit:cover;
    border-radius:10px;
}

.image-info{
    flex:1;
}

.image-actions{
    width:220px;
}
</style>
</head>

<body class="bg-light">

<div class="container mt-4">

<h2>Gallery Control Panel</h2>

<div class="top-buttons mb-4">
    <a href="?section=years" class="btn btn-primary">Manage Years</a>
    <a href="?section=events" class="btn btn-dark">Manage Events</a>
    <a href="?section=images" class="btn btn-secondary">Manage Images</a>
</div>

<div class="container-box">

<?php
$section = $_GET['section'] ?? 'years';

/* ================= YEARS ================= */
if($section=="years"){

echo "<h4>All Years</h4><hr>";

$q=mysqli_query($conn,"SELECT * FROM years ORDER BY year DESC");

while($row=mysqli_fetch_assoc($q)){
?>

<div class="d-flex mb-2 align-items-center">
    <div class="form-control me-2" style="max-width:150px">
        <?php echo $row['year']; ?>
    </div>

    <a class="btn btn-danger btn-sm"
       href="delete_year.php?id=<?php echo $row['id']; ?>"
       onclick="return confirm('Delete this year?')">Delete</a>
</div>

<?php } } ?>


<?php
/* ================= EVENTS ================= */
if($section=="events"){

echo "<h4 class='mb-4'>All Events</h4>";

$q=mysqli_query($conn,"
SELECT events.*, years.year
FROM events
JOIN years ON events.year_id=years.id
ORDER BY years.year DESC");

while($row=mysqli_fetch_assoc($q)){
?>

<div class="card mb-3 shadow-sm">
    <div class="card-body d-flex justify-content-between align-items-center">

        <!-- Left side -->
        <div>
            <form method="POST" action="update_event.php" class="d-flex align-items-center gap-2">

                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

                <input type="text"
                       name="event_name"
                       value="<?php echo $row['event_name']; ?>"
                       class="form-control"
                       style="width:250px"
                       required>

                <button type="submit" class="btn btn-primary btn-sm">
                    Update
                </button>

            </form>

            <small class="text-muted">
                Year: <b><?php echo $row['year']; ?></b>
            </small>
        </div>

        <!-- Right side -->
        <div>
            <a class="btn btn-danger btn-sm"
               href="delete_event.php?id=<?php echo $row['id']; ?>"
               onclick="return confirm('Delete this event?')">
               Delete
            </a>
        </div>

    </div>
</div>

<?php } } ?>


<?php
/* ================= IMAGES ================= */

if($section=="images"){

echo "<h4>All Images</h4><hr>";

$q=mysqli_query($conn,"
SELECT images.*, events.event_name, years.year
FROM images
JOIN events ON images.event_id=events.id
JOIN years ON events.year_id=years.id
ORDER BY images.id DESC");

while($row=mysqli_fetch_assoc($q)){

    $year = $row['year'];
    $file = $row['file_name'];

    /* New structure */
    $newFilePath = $_SERVER['DOCUMENT_ROOT']."/iiit-gallery/assets/uploads/$year/event_".$row['event_id']."/$file";
    $newPath = "/iiit-gallery/assets/uploads/$year/event_".$row['event_id']."/$file";

    /* Old structure */
    $oldFolder = preg_replace('/[^A-Za-z0-9]/', '_', $row['event_name']);
    $oldFilePath = $_SERVER['DOCUMENT_ROOT']."/iiit-gallery/assets/uploads/$year/$oldFolder/$file";
    $oldPath = "/iiit-gallery/assets/uploads/$year/$oldFolder/$file";

    if(file_exists($newFilePath)){
        $path = $newPath;
    }
    elseif(file_exists($oldFilePath)){
        $path = $oldPath;
    }
    else{
        continue;
    }
?>
    <div class="image-row">

        <div class="image-left">
            <img src="<?php echo $path; ?>" class="preview">
        </div>

        <div class="image-info">
            <b><?php echo $row['event_name']; ?></b>
            <div class="text-muted"><?php echo $row['year']; ?></div>
        </div>

        <div class="image-actions">

            <form action="replace_image.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                <input type="file" name="image" required class="form-control form-control-sm">
                <button class="btn btn-warning btn-sm mt-1 w-100">Replace</button>
            </form>

            <button class="btn btn-danger btn-sm mt-2 delete-btn w-100"
                    data-id="<?php echo $row['id']; ?>">
                Delete
            </button>

        </div>

    </div>

<?php 
    } // end while
} // end if images
?>
<!-- ================= AJAX DELETE SCRIPT ================= -->
<script>
document.addEventListener("DOMContentLoaded", function(){

    document.querySelectorAll(".delete-btn").forEach(button => {

        button.addEventListener("click", function(){

            if(!confirm("Delete image?")) return;

            let id = this.getAttribute("data-id");
            let parentDiv = this.closest(".image-row");

            fetch("delete_image.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                },
                body: "id=" + id
            })
            .then(res => res.text())
            .then(data => {

                if(data.trim() === "success"){
                    parentDiv.remove();
                } else {
                    alert("Delete failed: " + data);
                }

            });

        });

    });

});
</script>

<?php include_once __DIR__ . "/../includes/footer.php"; ?>
</body>
</html>