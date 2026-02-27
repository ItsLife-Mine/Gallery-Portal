<?php
require_once "config/db.php";

// Get latest year id
$latestYearQuery = mysqli_query($conn, "SELECT id FROM years ORDER BY year DESC LIMIT 1");
$latestYear = mysqli_fetch_assoc($latestYearQuery);
$year_id = isset($_GET['year']) ? $_GET['year'] : $latestYear['id'];

// Fetch all years
$years = mysqli_query($conn, "SELECT * FROM years ORDER BY year DESC");

// Fetch selected year name
$currentYearQuery = mysqli_query($conn, "SELECT year FROM years WHERE id='$year_id'");
$currentYear = mysqli_fetch_assoc($currentYearQuery);

// Fetch events of selected year
$events = mysqli_query($conn, "SELECT * FROM events WHERE year_id='$year_id'");
?>

<!DOCTYPE html>
<html>
<head>
<title>IIIT Delhi Gallery</title>

<style>
body { 
    font-family: Arial; 
    margin:0; 
    background:#f4f6f9; 
}

/* Header */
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

/* Layout */
.container {
    display:flex;
}

/* Sidebar */
.sidebar {
    width:250px;
    background:#0f2a44;
    padding:20px;
    min-height:100vh;
}

.sidebar h3 { 
    color:white; 
}

.sidebar a {
    display:block;
    padding:10px;
    margin:5px 0;
    text-decoration:none;
    background:#16395d;
    color:white;
    border-radius:5px;
}

.sidebar a:hover { 
    background:#1d4f7a; 
}

/* Content */
.content { 
    flex:1; 
    padding:30px; 
}

/* Event Grid */
.events-grid{
    display:grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap:30px;
    margin-top:30px;
}

.event-card{
    background:white;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 8px 20px rgba(0,0,0,0.1);
    transition:0.3s;
    cursor:pointer;
}

.event-card:hover{
    transform:translateY(-8px);
    box-shadow:0 15px 35px rgba(0,0,0,0.2);
}

.event-card img{
    width:100%;
    height:220px;
    object-fit:cover;
}

.event-title{
    padding:15px;
    font-weight:bold;
    font-size:18px;
    color:#0f2a44;
}
</style>

</head>

<body>

<!-- Header -->
<div class="top-header">
    <div class="logo-section">
        <img src="assets/uploads/iiit-logo.png">
        <div class="title-text">
            <h2>INDRAPRASTHA INSTITUTE OF INFORMATION TECHNOLOGY DELHI</h2>
            <p>An Autonomous Institute of Govt. of NCT of Delhi</p>
        </div>
    </div>
</div>

<div class="container">

<!-- Sidebar -->
<div class="sidebar">
<h3>Years</h3>

<?php while($row = mysqli_fetch_assoc($years)) { ?>
    <a href="?year=<?php echo $row['id']; ?>">
        <?php echo $row['year']; ?>
    </a>
<?php } ?>

</div>

<!-- Main Content -->
<div class="content">

<h2><?php echo $currentYear['year']; ?> Events</h2>

<div class="events-grid">

<?php 
if(mysqli_num_rows($events) > 0){

while($event = mysqli_fetch_assoc($events)) { 

    $event_id = $event['id'];

    // Fetch first image of event
    $imgQuery = mysqli_query($conn,"
    SELECT images.file_name, events.event_name, years.year
    FROM images
    JOIN events ON images.event_id = events.id
    JOIN years ON events.year_id = years.id
    WHERE images.event_id='$event_id'
    LIMIT 1
");

$imgData = mysqli_fetch_assoc($imgQuery);

$imagePath = "assets/uploads/default.png"; // fallback

if($imgData){

    $year = $imgData['year'];
    $file = $imgData['file_name'];

    /* 1️⃣ New Structure */
    $newFolder = "assets/uploads/$year/event_".$event_id."/";
    $newFullPath = $newFolder.$file;

    /* 2️⃣ Old Structure */
    $eventName = trim($imgData['event_name']);
    $eventName = preg_replace('/[^A-Za-z0-9]/', '_', $eventName);
    $oldFolder = "assets/uploads/$year/$eventName/";
    $oldFullPath = $oldFolder.$file;

    if(file_exists($newFullPath)){
        $imagePath = $newFullPath;
    }
    elseif(file_exists($oldFullPath)){
        $imagePath = $oldFullPath;
    }
}
?>

<a href="event.php?event_id=<?php echo $event_id; ?>" style="text-decoration:none;">
    <div class="event-card">
        <img src="<?php echo $imagePath; ?>">
        <div class="event-title">
            <?php echo $event['event_name']; ?>
        </div>
    </div>
</a>

<?php 
}
} else {
    echo "<p>No events found for this year.</p>";
}
?>

</div>
</div>
</div>

<?php include "includes/footer.php"; ?>
</body>
</html>