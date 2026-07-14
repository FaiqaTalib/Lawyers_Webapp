<?php include "header.php";
$conn = mysqli_connect("localhost", "root", "", "project1_db");

$id = $_GET['Id'];

// Pehle Lawyer ka data lekar aana
$select = "SELECT lawyers.*, services.sname 
           FROM lawyers 
           INNER JOIN services ON lawyers.services_id = services.id 
           WHERE lawyers.lid = $id";
$result = mysqli_query($conn, $select);
$lawyer = mysqli_fetch_assoc($result);
?>

<h1 class="alert alert-info">Update Lawyers Data....</h1>
<form method="post" enctype="multipart/form-data">
    <select class="form-select" name="services_id" required>
        <option value="">Select Service</option>
        <?php
        $service_q = "SELECT * FROM services";
        $service_res = mysqli_query($conn, $service_q);
        while ($service = mysqli_fetch_assoc($service_res)) { ?>
            <option value="<?php echo $service['id']; ?>" 
                <?php if ($service['id'] == $lawyer['services_id']) echo "selected"; ?>>
                <?php echo $service['sname']; ?>
            </option>
        <?php } ?>
    </select>

    <input type="text" name="name" value="<?php echo $lawyer['name'] ?>" class="form-control">
    <input type="text" name="experience" value="<?php echo $lawyer['Experienced_years'] ?>" class="form-control">
    <input type="text" name="location" value="<?php echo $lawyer['location'] ?>" class="form-control">
    <textarea name="description" class="form-control"><?php echo $lawyer['description']; ?></textarea>
    
    <input type="file" name="image" class="form-control">
    <img src="lawyersimg/<?php echo $lawyer['image'] ?>" alt="" height="200px" width="200px"> <br>
    
    <input type="submit" name="btn_upd" value="Update Lawyer" class="btn btn-info mt-2">
</form>

<?php
if (isset($_POST['btn_upd'])) {
    $services_id = $_POST['services_id'];
    $name = $_POST['name'];
    $experience = $_POST['Experienced_years'];
    $location = $_POST['location'];
    $desc  = $_POST['description'];

    // File upload
    $filename = $_FILES['image']['name'];
    $tempname = $_FILES['image']['tmp_name'];

    if ($filename != "") {
        move_uploaded_file($tempname, "lawyersimg/$filename");
        $update = "UPDATE lawyers 
                   SET services_id='$services_id', name='$name', Experienced_years='$experience', location='$location', description='$desc', image='$filename' 
                   WHERE lid = $id";
    } else {
        $update = "UPDATE lawyers 
                   SET services_id='$services_id', name='$name', Experienced_years='$experience', location='$location', description='$desc' 
                   WHERE lid = $id";
    }

    $result = mysqli_query($conn, $update);

    if ($result) {
        echo "<script>
                alert('Lawyer has been updated.');
                window.location.href='show_lawyer.php';
              </script>";
    } else {
        echo "<script>alert('Lawyer has not been updated: " . mysqli_error($conn) . "')</script>";
    }
}
?>
<?php include "footer.php"; ?>
