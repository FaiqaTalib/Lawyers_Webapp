<?php 
include "header.php";
$conn = mysqli_connect("localhost", "root", "", "project1_db");

// --- Status Update (if admin clicks button)
if (isset($_GET['update_status'])) {
    $id = intval($_GET['update_status']);
    $status = mysqli_real_escape_string($conn, $_GET['status']);
    $update = "UPDATE appointments SET status='$status' WHERE id=$id";
    mysqli_query($conn, $update);
    echo "<script>alert('✅ Appointment status updated!'); window.location='view_appointments.php';</script>";
    exit();
}

// join query: appointments + user + lawyer + service
$query = "SELECT a.*, 
                 c.fname AS client_name, 
                 c.email AS client_email, 
                 l.name AS lawyer_name, 
                 s.sname AS service_name
          FROM appointments a
          INNER JOIN cusregistration c ON a.user_id = c.id
          INNER JOIN lawyers l ON a.lawyer_id = l.lid
          INNER JOIN services s ON a.service = s.id
          ORDER BY a.created_at DESC";

$result = mysqli_query($conn, $query);
?>

<div class="container mt-5 mb-5">
  <div class="card shadow-lg border-0">
    <div class="card-body">
      <h3 class="mb-4">📅 Manage Appointments</h3>

      <div class="table-responsive">
        <table class="table table-bordered table-striped text-center align-middle">
          <thead class="table-dark">
            <tr>
              <th>#</th>
              <th>Client</th>
              <th>Email</th>
              <th>Lawyer</th>
              <th>Service</th>
              <th>Date</th>
              <th>Time</th>
              <th>Notes</th>
              <th>Status</th>
              <th>Booked At</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php 
            if (mysqli_num_rows($result) > 0) {
              $i = 1;
              while ($row = mysqli_fetch_assoc($result)) { 
                // Status badge color
                $badgeClass = "secondary";
                if ($row['status'] == 'pending') $badgeClass = "warning";
                elseif ($row['status'] == 'approved') $badgeClass = "success";
                elseif ($row['status'] == 'rejected') $badgeClass = "danger";
                elseif ($row['status'] == 'completed') $badgeClass = "primary";
            ?>
              <tr>
                <td><?php echo $i++; ?></td>
                <td><?php echo $row['client_name']; ?></td>
                <td><?php echo $row['client_email']; ?></td>
                <td><?php echo $row['lawyer_name']; ?></td>
                <td><?php echo $row['service_name']; ?></td>
                <td><?php echo $row['appointment_date']; ?></td>
                <td><?php echo $row['appointment_time']; ?></td>
                <td><?php echo !empty($row['notes']) ? $row['notes'] : '-'; ?></td>
                <td>
                  <span class="badge bg-<?php echo $badgeClass; ?>">
                    <?php echo ucfirst($row['status']); ?>
                  </span>
                </td>
                <td><?php echo date("d M Y h:i A", strtotime($row['created_at'])); ?></td>
               <td>
  <div class="btn-group" role="group">
    <a href="view_appointments.php?update_status=<?php echo $row['id']; ?>&status=approved" 
       class="btn btn-success btn-sm">Approve</a>
    <a href="view_appointments.php?update_status=<?php echo $row['id']; ?>&status=rejected" 
       class="btn btn-danger btn-sm">Reject</a>
    <a href="view_appointments.php?update_status=<?php echo $row['id']; ?>&status=completed" 
       class="btn btn-primary btn-sm">Complete</a>
    

  </div>
</td>

              </tr>
            <?php } 
            } else { ?>
              <tr>
                <td colspan="11" class="text-danger">⚠ No appointments found!</td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>

    </div>
  </div>
</div>

<?php include "footer.php"; ?>
