<?php 
include "header.php";
$conn = mysqli_connect("localhost", "root", "", "project1_db");
$id = $_GET['Id'];
$select = "SELECT * FROM lawyers INNER JOIN services ON lawyers.services_id = services.id WHERE lawyers.lid = $id";
$result = mysqli_query($conn, $select);
$row = mysqli_fetch_assoc($result);
?>

<section class="hero-wrap hero-wrap-2" style="background-image: url('images/bg_1.jpg');" data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
        <h1 class="mb-3 bread">Further details</h1>
        <p class="breadcrumbs">
          <span class="mr-2"><a href="index.html">Home <i class="ion-ios-arrow-forward"></i></a></span> 
          <span>Further details <i class="ion-ios-arrow-forward"></i></span>
        </p>
      </div>
    </div>
  </div>
</section>
<div class="container my-5">

  <div class="card shadow-lg border-0" style="border-radius:15px; overflow:hidden;">
    <div class="row g-0">

      <!-- Lawyer Image -->
      <div class="col-md-5 col-sm-12">
        <img src="adminpanel/lawyersimg/<?php echo $row['image']?>" 
             alt="<?php echo $row['name']?>" 
             style="width:100%; height:100%; object-fit:cover;">
      </div>

      <!-- Lawyer Details -->
      <div class="col-md-7 col-sm-12 p-5">
        <h2 style="font-weight:bold;"><?php echo $row['name'] ?></h2>
        <h5 class="text-muted"><?php echo $row['sname'] ?></h5>
        <hr>

        <p style="font-size:16px; margin-bottom:8px;">
          <strong>Experience:</strong> <?php echo $row['Experienced_years'] ?> Years
        </p>
        <p style="font-size:16px; margin-bottom:8px;">
          <strong>Location:</strong> <?php echo $row['location'] ?>
        </p>

    <a href="book_appointment.php?lawyer_id=<?php echo $row['lid']; ?>" 
   class="btn btn-primary btn-lg" 
   style="border-radius:30px; padding:10px 30px;">
   <i class="bi bi-calendar-check"></i> Book Appointment
</a>




        <hr>

        <h5 style="font-weight:bold;">About Lawyer</h5>
        <p style="text-align:justify; line-height:1.7; font-size:15px;">
          <?php echo $row['description'] ?>
        </p>
      </div>

    </div>
  </div>

</div>

<?php include "footer.php" ?>
