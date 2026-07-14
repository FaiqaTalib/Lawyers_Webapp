<?php 
include "header.php"; 
$conn = mysqli_connect("localhost", "root", "", "project1_db");  
$id = $_SESSION['id'];  

$select = "SELECT * FROM cusregistration WHERE id = $id"; 
$result = mysqli_query($conn, $select);  

if ($row = mysqli_fetch_assoc($result)) {         
?>     
 <section class="hero-wrap hero-wrap-2" style="background-image: url('images/bg_1.jpg');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text align-items-end justify-content-center">
          <div class="col-md-9 ftco-animate pb-5 text-center">
            <h1 class="mb-3 bread"></h1>
           
          </div>
        </div>
      </div>
    </section>
<div class="container mt-5">
  <h1 class="text-center mb-4">User Profile</h1>
  <div class="row d-flex justify-content-center">
    <div class="col-md-8 col-lg-6">
      <div class="card shadow-lg border-0" style="border-radius: 15px;">
        <div class="card-body p-4">
          <div class="d-flex flex-column align-items-center text-center">
            <!-- Profile Image -->
            <!-- Profile Image from DB -->
        <img src="cusRegimg/<?php echo $row['Image']?>" 
                 alt="Profile Image" 
                 class="rounded-circle mb-3" 
                 style="width: 150px; height: 150px; object-fit: cover;">
            
            <!-- User Info -->
           <h5 class="mb-2"> <strong>User Id:</strong><?php echo $row['id']; ?></h5>
            <h5 class="mb-2"> <strong>User Name:</strong><?php echo $row['fname']; ?></h5>
            <h5 class="text-muted mb-3"><strong> User Email:</strong> <?php echo $row['email']; ?></h5>
            
            <div class="card bg-light w-100 mb-3 p-3 rounded">
              <h5 class="mb-1"><strong> User DOB:</strong> <?php echo $row['Dob']; ?></h5>
            </div>
              <!-- Button -->
<div class="d-grid gap-2 w-100">
  <a href="show_appointments.php" class="btn btn-outline-primary">Show Appointments</a>
  <a href="edit_profile.php" class="btn btn-outline-success">Edit Profile</a>
</div>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php 
} else {     
    echo "<p class='text-center text-danger mt-5'>User not found</p>"; 
}  

include "footer.php"; 
?>
