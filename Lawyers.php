<?php 
include "header.php";
$conn = mysqli_connect("localhost", "root", "", "project1_db");


$search_query = isset($_GET['query']) ? mysqli_real_escape_string($conn, $_GET['query']) : '';

if (!empty($search_query)) {
    $lawyerQuery = "
        SELECT * FROM lawyers 
        INNER JOIN services ON lawyers.services_id = services.id 
        WHERE lawyers.location LIKE '%$search_query%' 
           OR services.sname LIKE '%$search_query%'
           OR lawyers.name LIKE '%$search_query%'
    ";
} else {
    $lawyerQuery = "
        SELECT * FROM lawyers 
        INNER JOIN services ON lawyers.services_id = services.id
    ";
}
$search_query = isset($_GET['query']) ? mysqli_real_escape_string($conn, $_GET['query']) : '';
$service_id   = isset($_GET['service_id']) ? intval($_GET['service_id']) : 0;

if (!empty($search_query)) {
    // Search filter
    $lawyerQuery = "
        SELECT * FROM lawyers 
        INNER JOIN services ON lawyers.services_id = services.id 
        WHERE lawyers.location LIKE '%$search_query%' 
           OR services.sname LIKE '%$search_query%'
           OR lawyers.name LIKE '%$search_query%'
    ";
} elseif ($service_id > 0) {
    // Service filter
    $lawyerQuery = "
        SELECT * FROM lawyers 
        INNER JOIN services ON lawyers.services_id = services.id
        WHERE services.id = $service_id
    ";
} else {
    // Default: show all
    $lawyerQuery = "
        SELECT * FROM lawyers 
        INNER JOIN services ON lawyers.services_id = services.id
    ";
}

$lawyerResult = mysqli_query($conn, $lawyerQuery);


$lawyerResult = mysqli_query($conn, $lawyerQuery);
?>


<!-- Hero Section -->
<section class="hero-wrap hero-wrap-2" style="background-image: url('images/bg_1.jpg');" data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
        <h1 class="mb-3 bread">Find Your Lawyer</h1>
        <p class="breadcrumbs">
          <span class="mr-2"><a href="index.php">Home <i class="ion-ios-arrow-forward"></i></a></span> 
          <span>Attorneys <i class="ion-ios-arrow-forward"></i></span>
        </p>
      </div>
    </div>
  </div>
</section>
<!--  Professional Search Form -->
<div class="container my-4">
  <div class="card shadow-lg border-0 rounded-3 mx-auto" style="max-width: 700px;">
    <div class="card-body p-4">
      <h4 class="mb-4 text-center text-primary">Find a Lawyer</h4>
      <form method="GET" class="d-flex justify-content-center">
        
        <!-- Input Group with Button -->
        <div class="input-group" style="max-width: 600px;">
          <span class="input-group-text bg-primary text-white">
            <i class="bi bi-search"></i>
          </span>
          <input type="text" 
                 name="query" 
                 class="form-control" 
                 placeholder="Search by Service or Location Here..." 
                 value="<?php echo isset($_GET['query']) ? htmlspecialchars($_GET['query']) : ''; ?>">
          <button type="submit" class="btn btn-primary">
            Search
          </button>
        </div>

      </form>
    </div>
  </div>
</div>



<!-- Lawyers Section -->
<section class="ftco-section">
  <div class="container-fluid px-md-5">
    <div class="row">
      <?php 
      if (mysqli_num_rows($lawyerResult) > 0) {
        while ($row = mysqli_fetch_assoc($lawyerResult)) { ?>
          <div class="col-lg-3 col-md-6 mb-4">

            <!-- Flip Card -->
            <div style="perspective:1000px;">
              <div style="position:relative; width:100%; height:350px; text-align:center; transition:transform 0.8s; transform-style:preserve-3d;" 
                   onmouseover="this.style.transform='rotateY(180deg)'" 
                   onmouseout="this.style.transform='rotateY(0deg)'">
                
                <!-- Front Side -->
                <div style="position:absolute; width:100%; height:100%; backface-visibility:hidden; border:2px solid #ddd; border-radius:10px; overflow:hidden; box-shadow:0 2px 6px rgba(0,0,0,0.2);">
                  <img src="adminpanel/lawyersimg/<?php echo $row['image']?>" 
                       alt="<?php echo $row['name']?>" 
                       style="width:100%; height:200px; object-fit:cover;">
                  <div style="padding:20px;">
                    <h5><?php echo $row['name']?></h5>
                    <p class="text-muted mb-1"><?php echo $row['sname']?></p>
                    <small><strong><?php echo $row['Experienced_years']?> Years Experience</strong></small>
                  </div>
                </div>

                <!-- Back Side -->
                <div style="position:absolute; width:100%; height:100%; backface-visibility:hidden; background:#f8f9fa; border:1px solid #ddd; border-radius:10px; padding:15px; transform:rotateY(180deg); box-shadow:0 2px 6px rgba(0,0,0,0.2);">
                  <blockquote style="font-size:14px; max-height:120px; overflow:hidden;">
                    <?php echo substr($row['description'], 0, 100) . (strlen($row['description']) > 100 ? "..." : ""); ?>
                  </blockquote>
                  <div class="d-flex align-items-center mt-5 mb-3">
                    <img src="adminpanel/lawyersimg/<?php echo $row['image']?>" 
                         alt="<?php echo $row['name']?>" 
                         style="width:50px; height:50px; border-radius:50%; object-fit:cover; margin-right:10px;">
                    <div>
                      <h6 class="mb-0"><?php echo $row['location']?></h6>
                      <small class="text-muted"><?php echo $row['sname']?></small>
                    </div>
                  </div>
                  <div class="text-center mt-3 ">
                    <a href="lawyerdetail.php?Id=<?php echo $row['lid']?>" class="btn btn-primary btn-sm">View Profile</a>
                  </div>
                </div>

              </div>
            </div>
            <!-- End Flip Card -->

          </div>
        <?php } 
      } else { ?>
        <p class="text-center w-100">⚠ No lawyers found for your search.</p>
      <?php } ?>
    </div>
  </div>
</section>

<?php include "footer.php"; ?>
