<?php
session_start();
?>


<!DOCTYPE html>
<html lang="en">
  <head>
    <title>Lawyers Website</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900" rel="stylesheet">

    <link rel="stylesheet" href="css/open-iconic-bootstrap.min.css">
    <link rel="stylesheet" href="css/animate.css">
    
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">
    <link rel="stylesheet" href="css/magnific-popup.css">

    <link rel="stylesheet" href="css/aos.css">

    <link rel="stylesheet" href="css/ionicons.min.css">
    
    <link rel="stylesheet" href="css/flaticon.css">
    <link rel="stylesheet" href="css/icomoon.css">
    <link rel="stylesheet" href="css/style.css">
  </head>
  <body>
    
	  <nav class="navbar px-md-0 navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
	    <div class="container">
	      <a class="navbar-brand" href="index.php">Lawyers <span> Website</span></a>
	      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
	        <span class="oi oi-menu"></span> Menu
	      </button>

	      <div class="collapse navbar-collapse" id="ftco-nav">
	        <ul class="navbar-nav ml-auto">
	          <li class="nav-item active"><a href="index.php" class="nav-link">Home</a></li>
	          <li class="nav-item"><a href="about.php" class="nav-link">About</a></li>
	          <li class="nav-item"><a href="lawyers.php" class="nav-link">Lawyers</a></li>
	          <li class="nav-item"><a href="services.php" class="nav-link">Services</a></li>
	          <li class="nav-item"><a href="case.php" class="nav-link">Case Studies</a></li>
	          <li class="nav-item"><a href="blog.php" class="nav-link">Blog</a></li>
	          <li class="nav-item"><a href="contact.php" class="nav-link">Contact</a></li>
            <?php if (isset($_SESSION['email'])) {
    echo '
    <li class="nav-item">
        <a class="nav-link" href="profile.php">' . $_SESSION['email'] . '</a>
    </li>
    <li class="nav-item">
        <form method="post" class="form-inline my-2 my-lg-0">
            <input class="btn btn-danger btn-sm" type="submit" value="Logout" name="btn_logout">
        </form>
    </li>';
} else {
    echo '
    
      	          <li class="nav-item"><a href="registration.php" class="nav-link">Registration</a></li>

    <li class="nav-item">
        <a class="nav-link" href="adminpanel/index.php">Login</a>
    </li>';
}
?>


	        </ul>
	      </div>
	    </div>
	  </nav> 
    <!-- END nav -->
     <?php
        if (isset($_POST['btn_logout'])) {
            session_destroy();
            echo "<script>window.location.href='index.php';</script>";
        }
        ?>