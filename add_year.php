<?php 
include "../config/db.php";
include "../config/config.php";
?>

<link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/admin.css">

<div class="form-box">

<h2>Add Year</h2>

<form method="post">

    <div class="input-group-modern">
        <input type="number" name="year" placeholder="Enter Year (e.g. 2024)" required>
        <button type="submit" name="add">Add</button>
    </div>

</form>

<?php
if(isset($_POST['add'])){

    $year = trim($_POST['year']);

    if(empty($year)){
        echo "<p style='color:red;'>Please enter a year</p>";
    }
    else{

        // Check if year already exists
        $check = mysqli_query($conn,"SELECT * FROM years WHERE year='$year'");

        if(mysqli_num_rows($check) > 0){
            echo "<p style='color:red;'>Year already exists ⚠</p>";
        }
        else{

            $insert = mysqli_query($conn,"INSERT INTO years(year) VALUES('$year')");

            if($insert){
                echo "<p class='success'>Year Added Successfully ✔</p>";
            }
            else{
                echo "<p style='color:red;'>Something went wrong</p>";
            }
        }
    }
}
?>

</div>