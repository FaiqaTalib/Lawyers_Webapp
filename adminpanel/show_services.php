<?php include "header.php";
$conn = mysqli_connect("localhost", "root", "", "project1_db");
$select = "SELECT * FROM services";
$result = mysqli_query($conn, $select);
?>

<h1 class="alert alert-info">Showing Lawyers Services Data...</h1>

<table class="table border">
    <thead>
        <tr>
            <th>Service Id</th>
            <th>Service Name</th>
            <th>Service Description</th>
            <th>Service Image</th>
            <th>Service Update</th>
            <th>Service Delete</th>

        </tr>
    </thead>
    <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['id'] ?></td>
                <td><?php echo $row['sname'] ?></td>
                <td><?php echo $row['sdesc'] ?></td>
                <td><img src="servicesimg/<?php echo $row['simage'] ?>" height="100px" width="100px" alt=""></td>
                <td><a href="update_service.php?Id=<?php echo $row['id'] ?>" class="btn btn-primary">Edit</a></td>
                <td><a href="delete_service.php?Id=<?php echo $row['id'] ?>" class="btn btn-danger">Delete</a></td>
            </tr>
        <?php   } ?>

    </tbody>
</table>



<?php include "footer.php"; ?>