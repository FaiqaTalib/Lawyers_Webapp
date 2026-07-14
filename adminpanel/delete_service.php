<?php include "header.php";
$conn = mysqli_connect("localhost", "root", "", "project1_db");
$id = $_GET['Id'];
$delete = "DELETE FROM services WHERE id = $id";
$result = mysqli_query($conn, $delete);
if ($result) {
    echo "<script>alert('Service has been deleted from database');
   window.location.href='show_services.php'
   </script>";
} else {
    echo "<script>alert('Service has been not deleted from database')</script>";
}
?>

<?php include "footer.php";
?>