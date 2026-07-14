<?php 
include "header.php";
$conn = mysqli_connect("localhost", "root", "", "project1_db");
$select = "SELECT * FROM services";
$result = mysqli_query($conn, $select);
?>

<section class="hero-wrap hero-wrap-2" style="background-image: url('images/bg_1.jpg');" data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
        <h1 class="mb-3 bread">Our Services</h1>
        <p class="breadcrumbs">
          <span class="mr-2"><a href="index.php">Home <i class="ion-ios-arrow-forward"></i></a></span> 
          <span>Our Services <i class="ion-ios-arrow-forward"></i></span>
        </p>
      </div>
    </div>
  </div>
</section>

<section class="ftco-section bg-light">
  <div class="container">
    <div class="row justify-content-center mb-5">
      <div class="col-md-8 text-center">
        <h2 class="heading-section mb-3">Explore Our Legal Services</h2>
        <p class="text-muted">We provide professional legal solutions for all your needs. Choose a service below to know more.</p>
      </div>
    </div>

    <div class="row g-4">
      <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <div class="col-md-6 col-lg-4 col-xl-3">
          <div class="card service-card h-100 shadow-sm border-0 rounded-3">
            
            <!-- Service Image -->
            <img src="adminpanel/servicesimg/<?php echo $row['simage']?>" 
                 alt="<?php echo $row['sname']?>" 
                 class="card-img-top" 
                 style="height:200px; object-fit:cover;">

            <div class="card-body text-center d-flex flex-column">
              <!-- Title -->
              <h5 class="card-title fw-bold mb-2">
                <?php echo $row['sname'] ?>
              </h5>

              <!-- Description -->
              <p class="card-text text-muted small flex-grow-1">
                <?php echo substr($row['sdesc'], 0, 80) . (strlen($row['sdesc']) > 80 ? '...' : ''); ?>
              </p>
            </div>

            <!-- Footer Button -->
            <div class="card-footer bg-white text-center border-0">
              <a href="lawyers.php?service_id=<?php echo $row['id']; ?>" class="btn btn-outline-primary btn-sm rounded-pill">
                Show Lawyers <i class="ion-ios-arrow-round-forward"></i>
              </a>
            </div>
          </div>
        </div>
      <?php } ?>
    </div>
  </div>
</section>

<style>
  .service-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }
  .service-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
  }
  .card-img-top {
    border-top-left-radius: .5rem;
    border-top-right-radius: .5rem;
  }
</style>

<?php include "footer.php"; ?>
