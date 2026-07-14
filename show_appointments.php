<?php 
include "header.php"; 
$conn = mysqli_connect("localhost", "root", "", "project1_db");  

if (!isset($_SESSION['id'])) {
    echo "<script>alert('Please login first!'); window.location='login.php';</script>";
    exit();
}

$user_id = $_SESSION['id'];  // logged in user ka id

// Sirf is user ke appointments fetch karna
$query = "SELECT a.*, 
                 u.fname AS client_name, 
                 u.email AS client_email,
                 l.name AS lawyer_name, 
                 s.sname AS service_name
          FROM appointments a
          INNER JOIN cusregistration u ON a.user_id = u.id
          INNER JOIN lawyers l ON a.lawyer_id = l.lid
          INNER JOIN services s ON a.service = s.id
          WHERE a.user_id = $user_id
          ORDER BY a.created_at DESC";

$result = mysqli_query($conn, $query);
?>

<section class="hero-wrap hero-wrap-2" style="background-image: url('images/bg_1.jpg');" data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
        <h1 class="mb-3 bread">All Appointments</h1>
        <p class="breadcrumbs">
          <span class="mr-2"><a href="index.php">Home <i class="ion-ios-arrow-forward"></i></a></span> 
          <span>Appointments <i class="ion-ios-arrow-forward"></i></span>
        </p>
      </div>
    </div>
  </div>
</section>

<div class="container my-5">
  <div class="card shadow-lg">
    <div class="card-body">
      <h3 class="mb-4">Appointments List</h3>

      <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover align-middle">
          <thead class="table-dark text-center">
            <tr>
              <th>#</th>
              <th>Client</th>
              <th>Lawyer</th>
              <th>Service</th>
              <th>Date</th>
              <th>Time</th>
              <th>Notes</th>
              <th>Status</th>
              <th>Booked On</th>
            </tr>
          </thead>
          <tbody>
            <?php if (mysqli_num_rows($result) > 0) {
              $i = 1;
              while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                  <td class="text-center"><?php echo $i++; ?></td>
                  <td>
                    <strong><?php echo $row['client_name']; ?></strong><br>
                    <small class="text-muted"><?php echo $row['client_email']; ?></small>
                  </td>
                  <td><?php echo $row['lawyer_name']; ?></td>
                  <td><?php echo $row['service_name']; ?></td>
                  <td class="text-center"><?php echo $row['appointment_date']; ?></td>
                  <td class="text-center"><?php echo $row['appointment_time']; ?></td>
                  <td><?php echo $row['notes'] ? $row['notes'] : '-'; ?></td>
                  <td class="text-center">
                    <?php 
                      $status = $row['status'];
                      $badgeClass = "secondary";
                      if ($status == "pending") $badgeClass = "warning";
                      elseif ($status == "approved") $badgeClass = "success";
                      elseif ($status == "rejected") $badgeClass = "danger";
                      elseif ($status == "completed") $badgeClass = "primary";
                    ?>
                    <span class="badge bg-<?php echo $badgeClass; ?> text-capitalize px-3 py-2">
                      <?php echo $status; ?>
                    </span>
                  </td>
                  <td class="text-center">
                    <?php echo date("d M Y, h:i A", strtotime($row['created_at'])); ?>
                  </td>
                </tr>
              <?php }
            } else { ?>
              <tr>
                <td colspan="9" class="text-center text-danger">⚠ No appointments found!</td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>

    </div>
  </div>
</div>

<?php include "footer.php"; ?>
