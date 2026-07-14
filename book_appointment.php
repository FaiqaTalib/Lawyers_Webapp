<?php 
include "header.php"; 
$conn = mysqli_connect("localhost", "root", "", "project1_db");

// 🛑 agar session me user id nahi hai to login page pe bhej do
if (!isset($_SESSION['id'])) {
    echo "<script>alert('⚠ Please login first to book an appointment!'); window.location='login.php';</script>";
    exit();
}

$user_id = $_SESSION['id'];
// user ka data
$user_query = "SELECT * FROM cusregistration WHERE id = ?";
$stmt = mysqli_prepare($conn, $user_query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$user_result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($user_result);

$lawyer = null;
if (isset($_GET['lawyer_id'])) {
    $lawyer_id = intval($_GET['lawyer_id']);
    $query = "SELECT lawyers.*, services.sname 
              FROM lawyers 
              INNER JOIN services ON lawyers.services_id = services.id
              WHERE lawyers.lid = ?";
    $stmt2 = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt2, "i", $lawyer_id);
    mysqli_stmt_execute($stmt2);
    $res2 = mysqli_stmt_get_result($stmt2);
    $lawyer = mysqli_fetch_assoc($res2);
}
?>
<section class="hero-wrap hero-wrap-2" style="background-image: url('images/bg_1.jpg');" data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
        <h1 class="mb-3 bread">Book Appointments Here</h1>
        <p class="breadcrumbs">
          <span class="mr-2"><a href="index.php">Home <i class="ion-ios-arrow-forward"></i></a></span> 
          <span>Appointments <i class="ion-ios-arrow-forward"></i></span>
        </p>
      </div>
    </div>
  </div>
</section>

<div class="container mt-5 mb-5">
  <h1 class="text-center mb-4">Book an Appointment</h1>

  <div class="row justify-content-center">
    <div class="col-md-10">
      <div class="card shadow-lg border-0">
        <div class="card-body p-4">

          <?php if ($lawyer) { ?>
            <!-- Lawyer Info -->
            <div class="card mb-4">
              <div class="row g-0">
                <div class="col-md-3 text-center">
                  <img src="adminpanel/lawyersimg/<?php echo $lawyer['image']; ?>"
                       alt="Lawyer Image" 
                       class="img-fluid rounded-circle p-2" 
                       style="width:150px;height:150px;object-fit:cover;">
                </div>
                <div class="col-md-9">
                  <div class="card-body">
                    <h4><?php echo $lawyer['name']; ?></h4>
                    <p><strong>Service:</strong> <?php echo $lawyer['sname']; ?></p>
                    <p><strong>Experience:</strong> <?php echo $lawyer['Experienced_years']; ?> Years</p>
                    <p><strong>Location:</strong> <?php echo $lawyer['location']; ?></p>
                  </div>
                </div>
              </div>
            </div>

            <!-- Appointment Form -->
            <form action="" method="post">
              <input type="hidden" name="lawyer_id" value="<?php echo $lawyer['lid']; ?>">
              <input type="hidden" name="service" value="<?php echo $lawyer['services_id']; ?>">

              <!-- Client Name -->
              <div class="mb-3">
                <label class="form-label"><strong>Your Name</strong></label>
                <input type="text" name="client_name" 
                       class="form-control" 
                       value="<?php echo $user['fname']; ?>" 
                       readonly>
              </div>

              <!-- Client Email -->
              <div class="mb-3">
                <label class="form-label"><strong>Your Email</strong></label>
                <input type="email" name="client_email" 
                       class="form-control" 
                       value="<?php echo $user['email']; ?>" 
                       readonly>
              </div>

              <!-- Date -->
              <div class="mb-3">
                <label class="form-label"><strong>Appointment Date</strong></label>
                <input type="date" name="appointment_date" class="form-control" required>
              </div>

              <!-- Time -->
              <div class="mb-3">
                <label class="form-label"><strong>Appointment Time</strong></label>
                <input type="time" name="appointment_time" class="form-control" required>
              </div>

              <!-- Notes -->
              <div class="mb-3">
                <label class="form-label"><strong>Description</strong></label>
                <textarea name="notes" class="form-control" rows="3" placeholder="Write your case details..."></textarea>
              </div>

              <!-- Submit -->
              <div class="d-grid">
                <button type="submit" name="book_now" class="btn btn-dark py-2">Book Appointment</button>
              </div>
            </form>
          <?php } else { ?>
            <p class="text-danger">⚠ No lawyer selected!</p>
          <?php } ?>

        </div>
      </div>
    </div>
  </div>
</div>

<?php 
include "footer.php"; 

if (isset($_POST['book_now'])) {
    $lawyer_id     = $_POST['lawyer_id'];
    $service       = $_POST['service'];
    $client_name   = $user['fname'];  // note: you had `$user['name']` but earlier you used `fname`
    $client_email  = $user['email'];
    $date          = $_POST['appointment_date'];
    $time          = $_POST['appointment_time'];
    $notes         = $_POST['notes'];

    // First: check if the same lawyer already has an appointment at same date & time
    $check_sql = "
        SELECT COUNT(*) as cnt
        FROM appointments
        WHERE lawyer_id = '$lawyer_id'
          AND appointment_date = '$date'
          AND appointment_time = '$time'
    ";
    $check_res = mysqli_query($conn, $check_sql);
    $row       = mysqli_fetch_assoc($check_res);

    if ($row['cnt'] > 0) {
        // Already booked
        echo "<script>alert('⚠ This time slot on that date is already booked. Please choose another slot.'); window.history.back();</script>";
    } else {
        // Not booked -> safe to insert
        $insert = "
            INSERT INTO appointments
              (user_id, lawyer_id, service, client_name, client_email, appointment_date, appointment_time, notes) 
            VALUES
              ('$user_id', '$lawyer_id', '$service', '$client_name', '$client_email', '$date', '$time', '$notes')
        ";

        if (mysqli_query($conn, $insert)) {
            echo "<script>alert('✅ Appointment booked successfully with " . $lawyer['name'] . "!'); window.location='show_appointments.php';</script>";
        } else {
            echo "❌ Error: " . mysqli_error($conn);
        }
    }
}

?>
