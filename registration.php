<?php 
include "header.php";
$conn = mysqli_connect("localhost", "root", "", "project1_db");
?>

<section class="ftco-consultation ftco-section ftco-no-pt ftco-no-pb img" style="background-image: url(images/bg_2.jpg);">
    <div class="overlay"></div>
    <div class="container">
        <div class="row d-md-flex justify-content-end">
            <div class="col-md-6 half p-2 py-5 pl-md-2 mt-5 ftco-animate heading-section heading-section-white">
                
                <h2 class="mb-4"> Registration</h2>
                <form action="" method="post" enctype="multipart/form-data" class="consultation"> 
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <input type="text" class="form-control" placeholder="First Name" name="fname" required>
                        </div>
                        <div class="col-md-6 mb-4">
                            <input type="text" class="form-control" placeholder="Last Name" name="lname" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <input type="email" class="form-control" name="email" placeholder="Your Email" required>
                    </div>

                    <div class="form-group">
                        <input type="password" class="form-control" name="password" placeholder="Your Password" required minlength="6">
                    </div>

                    <div class="form-group">
                        <input type="date" class="form-control" name="Dob" required>
                    </div>

                    <div class="form-group">
                        <input type="file" class="form-control" name="Image" required>
                    </div>

                    <div class="form-group">
                        <input type="submit" value="Register" class="btn btn-dark py-3 px-4" name="btn_cusreg">
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include "footer.php"; ?>

<?php
if (isset($_POST['btn_cusreg'])) {
    $fname = mysqli_real_escape_string($conn, $_POST['fname']);
    $lname = mysqli_real_escape_string($conn, $_POST['lname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = $_POST['password'];
    $dob = $_POST['Dob'];

    // ✅ Encrypt password using strong hashing
    $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

    // File upload
    $filename = $_FILES['Image']['name'];
    $tempname = $_FILES['Image']['tmp_name'];
    $folder = "cusRegimg/" . $filename;

    if (move_uploaded_file($tempname, $folder)) {
        // Insert query
        $insert = "INSERT INTO `cusregistration`(`fname`, `lname`, `email`, `password`, `Dob`, `Image`) 
                   VALUES ('$fname','$lname','$email','$hashed_pass','$dob','$filename')";
        
        $result = mysqli_query($conn, $insert);

        if ($result) {
            echo "<script>alert('✅ Registration successful!');</script>";
        } else {
            echo "❌ Error: " . mysqli_error($conn);
        }
    } else {
        echo "❌ Failed to upload image.";
    }
}
?>
