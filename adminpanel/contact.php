<?php include "header.php";
$conn = mysqli_connect("localhost", "root", "", "project1_db");
$select = "SELECT * FROM contact";
$result = mysqli_query($conn, $select);
?>

<h1 class="alert alert-info">Contact Data here...</h1>
<table class="table border">
    <thead>
        <tr>
            <th>Id</th>
            <th>Name</th>
            <th>Email</th>
            <th>Subject</th>
            <th>Message</th>
         </tr>
    </thead>
    <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['id'] ?></td>
                <td><?php echo $row['name'] ?></td>
                <td><?php echo $row['email'] ?></td>
                <td><?php echo $row['subject'] ?></td>
                <td><?php echo $row['message'] ?></td>

            </tr>
        <?php   } ?>




    </tbody>
</table>




<?php include "footer.php"; ?>