<?php include "header.php";
$conn = mysqli_connect("localhost", "root", "", "project1_db");
$id = $_GET['Id'];
$delete = "DELETE FROM lawyers WHERE lid = $id";
$result = mysqli_query($conn, $delete);
if ($result) {
    echo "<script>alert('Lawyer has been deleted from database');
   window.location.href='show_lawyer.php'
   </script>";
} else {
    echo "<script>alert('Lawyer has been not deleted from database')</script>";
}
?>

<?php include "footer.php";
?>