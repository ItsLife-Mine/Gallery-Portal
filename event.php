<?php
require_once "config/db.php";

if(!isset($_GET['event_id'])){
    die("Event not found");
}

$event_id = intval($_GET['event_id']);

/* Fetch Event */
$eventQuery = mysqli_query($conn, "SELECT * FROM events WHERE id='$event_id'");
$event = mysqli_fetch_assoc($eventQuery);

if(!$event){
    die("Invalid event");
}

/* Fetch Images */
$images = mysqli_query($conn,"
    SELECT images.*, events.event_name, years.year
    FROM images
    JOIN events ON images.event_id = events.id
    JOIN years ON events.year_id = years.id
    WHERE images.event_id = '$event_id'
");
?>
<!DOCTYPE html>
<html>
<head>
<title><?php echo htmlspecialchars($event['event_name']); ?></title>

<style>
body{
    font-family: Arial;
    margin:0;
    background:#f4f6f9;
}

.top-header {
    background: #ffffff;
    padding: 10px 30px;
    border-bottom: 2px solid #ddd;
}

.logo-section {
    display: flex;
    align-items: center;
}

.logo-section img {
    height: 60px;
    margin-right: 20px;
}

.title-text h2 {
    font-size: 18px;
    margin: 0;
    color: #0f2a44;
}

.title-text p {
    margin: 2px 0 0;
    font-size: 14px;
    color: #555;
}

.event-header {
    background:#0f2a44;
    color:white;
    padding:20px 40px;
    font-size:24px;
    font-weight:bold;
}

.content {
    padding:40px;
}

.back-btn {
    display:inline-block;
    background:#0f2a44;
    color:white;
    padding:8px 15px;
    border-radius:6px;
    text-decoration:none;
    margin-bottom:20px;
}

.back-btn:hover {
    background:#16395d;
}

.gallery-grid{
    display:grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap:30px;
    margin-top:30px;
}

.gallery-grid img{
    width:100%;
    border-radius:15px;
    cursor:pointer;
    transition:0.3s;
}

.gallery-grid img:hover{
    transform:scale(1.05);
    box-shadow:0 10px 25px rgba(0,0,0,0.3);
}

/* Lightbox */
#lightbox{
    display:none;
    position:fixed;
    z-index:999;
    left:0;
    top:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.92);
    justify-content:center;
    align-items:center;
}

#lightbox img{
    max-width:85%;
    max-height:85%;
    border-radius:15px;
}

.close{
    position:absolute;
    top:30px;
    right:50px;
    font-size:40px;
    color:white;
    cursor:pointer;
}
</style>
</head>

<body>

<!-- Top Header -->
<div class="top-header">
    <div class="logo-section">
        <img src="assets/uploads/iiit-logo.png">
        <div class="title-text">
            <h2>INDRAPRASTHA INSTITUTE OF INFORMATION TECHNOLOGY DELHI</h2>
            <p>An Autonomous Institute of Govt. of NCT of Delhi</p>
        </div>
    </div>
</div>

<div class="event-header">
   <?php echo htmlspecialchars($event['event_name']); ?>
</div>

<div class="content">

<div style="display:flex; gap:15px; align-items:center; margin-bottom:20px;">

    <a href="gallery.php" class="back-btn">
        ⬅ Back to Gallery
    </a>

    <?php if(!empty($event['more_link'])){ ?>
        <a href="<?php echo htmlspecialchars($event['more_link']); ?>"
           target="_blank"
           class="back-btn"
           style="background:#1e88e5;">
           View More Pictures
        </a>
    <?php } ?>

</div>

<div class="gallery-grid">

<?php

if(mysqli_num_rows($images) > 0){

    while($img = mysqli_fetch_assoc($images)){

        $year = $img['year'];
        $file = $img['file_name'];

        /* New structure */
        $newFilePath = $_SERVER['DOCUMENT_ROOT']."/iiit-gallery/assets/uploads/$year/event_".$img['event_id']."/$file";
        $newPath = "assets/uploads/$year/event_".$img['event_id']."/$file";

        /* Old structure */
        $oldFolder = preg_replace('/[^A-Za-z0-9]/', '_', $img['event_name']);
        $oldFilePath = $_SERVER['DOCUMENT_ROOT']."/iiit-gallery/assets/uploads/$year/$oldFolder/$file";
        $oldPath = "assets/uploads/$year/$oldFolder/$file";

        if(file_exists($newFilePath)){
            $path = $newPath;
        }
        elseif(file_exists($oldFilePath)){
            $path = $oldPath;
        }
        else{
            continue; // skip if not found
        }

        echo '<img src="'.$path.'" onclick="openLightbox(this.src)">';
    }

}else{
    echo "<p>No images available for this event.</p>";
}

?>

</div>
</div>
</div>

<!-- Lightbox -->
<div id="lightbox" onclick="closeLightbox()">
    <span class="close">&times;</span>
    <img id="lightbox-img">
</div>

<script>
function openLightbox(src){
    document.getElementById("lightbox").style.display="flex";
    document.getElementById("lightbox-img").src=src;
}

function closeLightbox(){
    document.getElementById("lightbox").style.display="none";
}
</script>

<?php include "includes/footer.php"; ?>
</body>
</html>