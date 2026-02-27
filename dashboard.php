<!DOCTYPE html>
<html>
<head>
<title>IIIT Gallery Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body{
    background:linear-gradient(135deg,#020617,#020617,#0f172a);
    color:white;
    font-family:Poppins, sans-serif;
}

/* sidebar */
.sidebar{
    height:100vh;
    background:rgba(15,23,42,0.95);
    backdrop-filter:blur(10px);
    padding-top:20px;
    border-right:1px solid rgba(255,255,255,0.08);
}

.logo{
    font-size:26px;
    font-weight:700;
    text-align:center;
    margin-bottom:30px;
}

.menu a{
    display:flex;
    align-items:center;
    gap:12px;
    padding:14px 22px;
    margin:6px 12px;
    border-radius:12px;
    color:#cbd5e1;
    text-decoration:none;
    transition:0.25s;
    font-size:17px;
}

.menu a:hover{
    background:linear-gradient(90deg,#6366f1,#22c55e);
    color:white;
    transform:translateX(6px);
}

.menu a.active{
    background:#6366f1;
    color:white;
}

/* top bar */
.topbar{
    padding:18px 30px;
    font-size:22px;
    font-weight:600;
}

/* content */
.content{
    padding:25px;
}

iframe{
    width:100%;
    height:82vh;
    border:none;
    border-radius:18px;
    background:white;
    box-shadow:0 10px 30px rgba(0,0,0,0.4);
}
/* IIIT Top Header */
.iiit-header{
    width:100%;
    background:#f1f5f9;
    padding:12px 25px;
    border-bottom:1px solid #ddd;
}

.header-left{
    display:flex;
    align-items:center;
    gap:18px;
}

.logo-img{
    height:42px;
}

.title .name{
    font-weight:700;
    color:#0f172a;
    font-size:16px;
}

.title .sub{
    font-size:13px;
    color:#475569;
}

</style>
</head>

<body>
    <!-- IIIT Header -->
<div class="iiit-header">
    <div class="header-left">
        <img src="../assets/uploads/iiit-logo.png" class="logo-img">
        <div class="title">
            <div class="name">INDRAPRASTHA INSTITUTE OF INFORMATION TECHNOLOGY DELHI</div>
            <div class="sub">An Autonomous Institute of Govt. of NCT of Delhi</div>
        </div>
    </div>
</div>

<div class="container-fluid">
<div class="row">

<!-- Sidebar -->
<div class="col-md-3 sidebar">
    <div class="logo">IIIT-D Admin</div>

    <div class="menu">
        <a href="add_year.php" target="frame"><i class="fa fa-calendar"></i> Add Year</a>
        <a href="add_event.php" target="frame"><i class="fa fa-folder"></i> Add Event</a>
        <a href="upload_images.php" target="frame"><i class="fa fa-upload"></i> Upload Images</a>
        <a href="manage_gallery.php" target="frame"><i class="fa fa-image"></i> Manage Gallery</a>
    </div>
</div>

<!-- Main -->
<div class="col-md-9">
    <div class="topbar">Gallery Control Panel</div>

    <div class="content">
        <iframe name="frame" src="welcome.php"></iframe>
    </div>
</div>

</div>
</div>

<?php include_once __DIR__ . "/../includes/footer.php"; ?>
</body>
</html>
