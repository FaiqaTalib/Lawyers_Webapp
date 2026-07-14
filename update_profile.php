<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "project1_db");

$id = $_SESSION['id'];
$name = $_POST['fname'];
$email = $_POST['email'];
$dob = $_POST['dob'];

// Handle image upload
$image = $_FILES['image']['name'];
$tmp_name = $_FILES['image']['tmp_name'];

if ($image) {
    $target = "cusRegimg/" . basename($image);
    move_uploaded_file($tmp_name, $target);

    $update = "UPDATE cusregistration SET fname='$name', email='$email', Dob='$dob', Image='$image' WHERE id=$id";
} else {
    $update = "UPDATE cusregistration SET fname='$name', email='$email', Dob='$dob' WHERE id=$id";
}

if (mysqli_query($conn, $update)) {
    echo "<script>alert('Profile updated successfully!'); window.location='profile.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
