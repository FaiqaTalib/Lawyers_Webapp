<?php 
include "header.php";
$conn = mysqli_connect("localhost", "root", "", "project1_db");

// ensure folder exists
$uploadDir = "Servicesimg/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}
?>

<h1 class="alert alert-info">Add Lawyers Service Data here...</h1>
<form method="post" enctype="multipart/form-data">
    <input type="text" name="sname" placeholder="Enter Service name:" class="form-control mb-2" required>
    <textarea name="sdesc" placeholder="Description" class="form-control mb-2" required></textarea>
    
    <!-- Image input field -->
    <input type="file" name="img" class="form-control mb-2" accept="image/*" required>
    
    <input type="submit" name="btn_add" value="Add Service" class="btn btn-info mt-2">
</form>

<?php
if (isset($_POST['btn_add'])) {
    $sname = $_POST['sname'];
    $desc  = $_POST['sdesc'];

    // image data
    $img   = $_FILES['img']['name'];
    $tmp   = $_FILES['img']['tmp_name'];
    $path  = $uploadDir . basename($img);

    // validate extension
    $ext = strtolower(pathinfo($img, PATHINFO_EXTENSION));
    $allowed = ["jpg","jpeg","png","gif"];

    if (in_array($ext, $allowed)) {
        if (move_uploaded_file($tmp, $path)) {
            // insert with correct column name
            $insert = "INSERT INTO services (sname, sdesc, simage) 
                       VALUES ('$sname', '$desc', '$img')";
            $result = mysqli_query($conn, $insert);

            if ($result) {
                echo "<script>alert('✅ Service has been added successfully!'); window.location.href='show_services.php';</script>";
            } else {
                echo "<script>alert('❌ Database insert failed: " . mysqli_error($conn) . "')</script>";
            }
        } else {
            echo "<script>alert('❌ Image upload failed')</script>";
        }
    } else {
        echo "<script>alert('⚠ Only JPG, JPEG, PNG, GIF allowed')</script>";
    }
}
?>

<?php include "footer.php"; ?>
