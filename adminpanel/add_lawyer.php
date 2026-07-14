<?php include "header.php";
$conn = mysqli_connect("localhost", "root", "", "project1_db");
?>

<h1 class="alert alert-info">Add Lawyers Details here....</h1>
<form method="post" enctype="multipart/form-data">
    <select class="form-select" name="services_id" required>
        <option value="">Select Service</option>
        <?php
        $select = "SELECT * FROM services";
        $result = mysqli_query($conn, $select);
        while ($row = mysqli_fetch_assoc($result)) { ?>
            <option value="<?php echo $row['id'] ?>"><?php echo $row['sname'] ?></option>
        <?php  } ?>
    </select>

    <input type="text" placeholder="Enter Lawyer name" class="form-control" name="name" required>
    <input type="text" placeholder="Enter Lawyer Experience" class="form-control" name="Experienced_years" required>
    <input type="text" placeholder="Enter Lawyer Location" class="form-control" name="location" required>
    <input type="text" placeholder="Enter Lawyer Description" class="form-control" name="description" required>

    <input type="file" class="form-control" name="image" required>
    <input type="submit" value="Add Lawyer" class="btn btn-info" name="btn_law">
</form>

<?php
if (isset($_POST['btn_law'])) {
    $services_id = $_POST['services_id'];
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $experience = $_POST['Experienced_years'];
    $location = $_POST['location'];

    // File Upload
    $filename = $_FILES['image']['name'];
    $temp_name = $_FILES['image']['tmp_name'];
    move_uploaded_file($temp_name, "lawyersimg/$filename");

    // ✅ Fixed query
    $insert = "INSERT INTO lawyers ( name,Experienced_years, location, description, image, services_id) 
               VALUES ('$name','$experience','$location','$desc','$filename','$services_id')";

    $result1 = mysqli_query($conn, $insert);

    if ($result1) {
        echo "<div class='alert alert-success'>✅ Data has been inserted successfully</div>";
    } else {
        echo "<div class='alert alert-danger'>❌ Failed to insert data: " . mysqli_error($conn) . "</div>";
    }
}
?>

<?php include "footer.php" ?>
