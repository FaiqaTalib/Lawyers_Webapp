<?php 
include "header.php"; 
$conn = mysqli_connect("localhost", "root", "", "project1_db");  
$id = $_SESSION['id'];  

$select = "SELECT * FROM cusregistration WHERE id = $id"; 
$result = mysqli_query($conn, $select);  
if ($row = mysqli_fetch_assoc($result)) { 
?>

<div class="container mt-5">
  <h1 class="text-center mb-4">Edit Profile</h1>
  <div class="row d-flex justify-content-center">
    <div class="col-md-8 col-lg-6">
      <div class="card shadow-lg border-0" style="border-radius: 15px;">
        <div class="card-body p-4">
          <form method="POST" action="update_profile.php" enctype="multipart/form-data">
            
            <!-- Name -->
            <div class="mb-3">
              <label class="form-label">Name</label>
              <input type="text" name="fname" class="form-control" 
                     value="<?php echo $row['fname']; ?>" required>
            </div>

            <!-- Email -->
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" 
                     value="<?php echo $row['email']; ?>" required>
            </div>

            <!-- DOB -->
            <div class="mb-3">
              <label class="form-label">Date of Birth</label>
              <input type="date" name="dob" class="form-control" 
                     value="<?php echo $row['Dob']; ?>" required>
            </div>

            <!-- Profile Image -->
            <div class="mb-3">
              <label class="form-label">Profile Image</label><br>
              <img src="cusRegimg/<?php echo $row['Image']?>" 
                   alt="Profile Image" 
                   class="rounded-circle mb-2" 
                   style="width:80px; height:80px; object-fit:cover;">
              <input type="file" name="image" class="form-control">
            </div>

            <!-- Submit -->
            <div class="d-grid">
              <button type="submit" class="btn btn-primary">Update Profile</button>
            </div>

          </form>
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
