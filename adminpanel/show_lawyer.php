<?php include "header.php";
$conn = mysqli_connect("localhost", "root", "", "project1_db");
$select = "SELECT * FROM lawyers inner join services on lawyers.services_id = services.id ";
$result = mysqli_query($conn, $select);
?>

<h1 class="alert alert-info">Showing Lawyers Data...</h1>

<table class="table border">
    <thead>
        <tr>
            <th>Lawyer Id</th>
            <th>Service Name</th>
            <th>lawyer Name</th>
            <th>Lawyer Experience</th>
            <th>Lawyer Location</th>
            <th>Lawyer Description</th>
            <th>Lawyer Image</th>
            <th> Update lawyer</th>
            <th> Delete lawyer</th>

        </tr>
    </thead>
    <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['lid'] ?></td>
                <td><?php echo $row['sname'] ?></td>
                 <td><?php echo $row['name'] ?></td>
                <td><?php echo $row['Experienced_years'] ?></td>
                <td><?php echo $row['location'] ?></td>
                <td><?php echo $row['description'] ?></td>
                <td><img src="lawyersimg/<?php echo $row['image'] ?>" height="100px" width="100px" alt=""></td>
                <td><a href="update_lawyer.php?Id=<?php echo $row['lid'] ?>" class="btn btn-primary">Edit</a></td>
                <td><a href="delete_lawyer.php?Id=<?php echo $row['lid'] ?>" class="btn btn-danger">Delete</a></td>
            </tr>
        <?php   } ?>

    </tbody>
</table>



<?php include "footer.php"; ?>