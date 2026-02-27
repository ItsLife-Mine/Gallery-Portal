<!DOCTYPE html>
<html>
<head>
<title>Welcome</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

<style>
body{
    margin:0;
    height:100vh;
    font-family:Poppins, sans-serif;
    color:white;
    display:flex;
    justify-content:center;
    align-items:center;
    background:#020617;
    overflow:hidden;
}

/* background image */
body::before{
    content:"";
    position:fixed;
    inset:0;
    background:url("../assets/uploads/img8.png") center/cover no-repeat;
    opacity:0.35;
}

/* dark overlay */
body::after{
    content:"";
    position:fixed;
    inset:0;
    background:linear-gradient(135deg,#020617cc,#020617,#020617);
}

/* content */
.welcome{
    position:relative;
    z-index:2;
    text-align:center;
}

.welcome h1{
    font-size:46px;
    font-weight:700;
}

.welcome p{
    color:#94a3b8;
    font-size:18px;
    margin-top:10px;
}

.cards{
    margin-top:40px;
    display:flex;
    gap:20px;
    justify-content:center;
    flex-wrap:wrap;
}

.card-btn{
    padding:18px 28px;
    border-radius:14px;
    background:rgba(255,255,255,0.06);
    backdrop-filter:blur(8px);
    text-decoration:none;
    color:white;
    transition:0.25s;
    border:1px solid rgba(255,255,255,0.1);
}

.card-btn:hover{
    background:linear-gradient(90deg,#6366f1,#22c55e);
    transform:translateY(-5px);
}
</style>
</head>

<body>

<div class="welcome">
    <h1>Welcome Admin 👋</h1>
    <p>Manage IIIT Delhi Gallery from here</p>

    <div class="cards">
        <a href="add_year.php" class="card-btn">Add Year</a>
        <a href="add_event.php" class="card-btn">Add Event</a>
        <a href="upload_images.php" class="card-btn">Upload Images</a>
        <a href="manage_gallery.php" class="card-btn">Manage Gallery</a>
    </div>
</div>

<?php include_once __DIR__ . "/../includes/footer.php"; ?>
</body>
</html>
