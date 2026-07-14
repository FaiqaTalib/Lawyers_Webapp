<?php include "header.php";
$conn = mysqli_connect("localhost", "root", "", "project1_db");
$select = "SELECT * FROM cusregistration";
$result = mysqli_query($conn, $select);
?>

<h1 class="alert alert-info">Registered Users...</h1>

<table class="table border">
    <thead>
        <tr>
           
            <th>FirstName</th>
            <th>Last Name</th>
            <th>Email </th>
            <th>Password</th>
            <th>Date Of Birth</th>
            <th>user Image</th>
         



        </tr>
    </thead>
    <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['fname'] ?></td>
                <td><?php echo $row['lname'] ?></td>
                <td><?php echo $row['email'] ?></td>
                <td><?php echo $row['Password'] ?></td>
                <td><?php echo $row['Dob'] ?></td>
                <td><img src="../cusRegimg/<?php echo $row['Image'] ?>" height="100px" width="100px" alt=""></td>

            
            </tr>
        <?php   } ?>

    </tbody>
</table>



<?php include "footer.php"; ?>