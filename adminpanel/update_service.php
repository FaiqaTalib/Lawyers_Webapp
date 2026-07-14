<?php include "header.php";
$conn = mysqli_connect("localhost", "root", "", "project1_db");

$id = $_GET['Id'];
$select = "SELECT * FROM services WHERE id = $id";
$result = mysqli_query($conn, $select);
$row = mysqli_fetch_assoc($result);
?>

<h1 class="alert alert-info">Update Services Data....</h1>
<form method="post" enctype="multipart/form-data">
    <input type="text" name="sname" value="<?php echo $row['sname'] ?>" class="form-control">
    
    <textarea name="sdesc" class="form-control"><?php echo $row['sdesc']; ?></textarea>
    
    <input type="file" name="simage" class="form-control">
    <img src="servicesimg/<?php echo $row['simage'] ?>" alt="" height="200px" width="200px"> <br>
    
    <input type="submit" name="btn_upd" value="Update Service" class="btn btn-info mt-2">
</form>

<?php
if (isset($_POST['btn_upd'])) {
    $sname = $_POST['sname'];
    $desc  = $_POST['sdesc'];

    $simage   = $_FILES['simage'];
    $filename = $_FILES['simage']['name'];
    $tempname = $simage['tmp_name'];

    if ($filename != "") {
        move_uploaded_file($tempname, "servicesimg/$filename");
        $update = "UPDATE services 
                   SET sname='$sname', sdesc='$desc', simage='$filename' 
                   WHERE id = $id";
    } else {
        $update = "UPDATE services 
                   SET sname='$sname', sdesc='$desc' 
                   WHERE id = $id";
    }

    $result = mysqli_query($conn, $update);

    if ($result) {
        echo "<script>
                alert('Service has been updated.');
                window.location.href='show_services.php';
              </script>";
    } else {
        echo "<script>alert('Service has not been updated.')</script>";
    }
}

include "footer.php";
?>
