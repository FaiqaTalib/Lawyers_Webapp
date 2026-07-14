<?php
$conn = mysqli_connect("localhost", "root", "", "project1_db");
include "header.php";
?>

<section class="ftco-consultation ftco-section ftco-no-pt ftco-no-pb img" style="background-image: url(images/bg_2.jpg);">
    <div class="overlay"></div>
    <div class="container">
        <div class="row d-md-flex justify-content-end">
            <div class="col-md-6 half p-2 py-5 pl-md-2 mt-5 ftco-animate heading-section heading-section-white">
                <h2 class="mb-4"> Login Here </h2>
                <form method="post" class="consultation">
                    <div class="form-group">
                        <input type="text" class="form-control" name="email" placeholder="Your Email" required>
                    </div>
                    <div class="form-group">
                        <input type="password" class="form-control" name="password" placeholder="Your Password" required>
                    </div>
                    <div class="form-group">
                        <input type="submit" value="Login" class="btn btn-dark py-3 px-4" name="btn_login">
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php


if (isset($_POST['btn_login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);

    $select = "SELECT * FROM cusregistration WHERE email='$email' AND Password='$pass'";
    $result = mysqli_query($conn, $select);

    if (mysqli_num_rows($result)) {
        $user = mysqli_fetch_assoc($result);

        $_SESSION['email'] = $user['email'];
        $_SESSION['id'] = $user['id'];

        if ($_SESSION['email'] == "stooba196@gmail.com" && $pass == '123456') {
            echo "<script>window.location.href='adminpanel/index.php'</script>";
        } else {
            echo "<script>window.location.href='index.php'</script>";
        }
    } else {
        echo "<script>alert('Login failed: Incorrect email or password');</script>";
    }
}
?>



<?php include "footer.php" ?>