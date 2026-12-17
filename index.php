
<?php
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Management System</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.min.css" rel="stylesheet">
</head>

<body class="bg-light">



<div class="col-md-4">
    <div class="card bg-success text-white shadow">
        <div class="card-body">
            <h5>Male Students</h5>
            <h2>
                <?php
                $male_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM students WHERE gender='Male'");
                $male_data = mysqli_fetch_assoc($male_query);
                echo $male_data['total'];
                ?>
            </h2>
        </div>
    </div>
</div>

<div class="col-md-4">
    <div class="card bg-danger text-white shadow">
        <div class="card-body">
            <h5>Female Students</h5>
            <h2>
                <?php
                $female_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM students WHERE gender='Female'");
                $female_data = mysqli_fetch_assoc($female_query);
                echo $female_data['total'];
                ?>
            </h2>
        </div>
    </div>
</div>


    <div class="col-md-4">
        <div class="card bg-primary text-white shadow">
            <div class="card-body">
                <h5>Total Students</h5>
                <h2>
                    <?php
                    $count_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM students");
                    $count_data = mysqli_fetch_assoc($count_query);
                    echo $count_data['total'];
                    ?>
                </h2>
            </div>
        </div>
    </div>

</div>


    <h2 class="text-center mb-4">Student Management System</h2>

    <div class="card shadow">

        <div class="card-header d-flex justify-content-between">
            <h5>Students Record</h5>

           <button class="btn btn-primary"
        data-bs-toggle="modal"
        data-bs-target="#addStudentModal">
    Add Student
</button>
        </div>

        <div class="card-body">

            <table id="studentTable" class="table table-bordered table-striped">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Roll Number</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Gender</th>
                        <th>Department</th>
                        <th>Semester</th>
                        <th>Address</th>
                        <th>Admission Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

               
<tbody>

<?php
$sql = "SELECT * FROM students";
$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo htmlspecialchars($row['full_name']); ?></td>
    <td><?php echo htmlspecialchars($row['roll_number']); ?></td>
    <td><?php echo htmlspecialchars($row['email']); ?></td>
    <td><?php echo htmlspecialchars($row['phone']); ?></td>
    <td><?php echo htmlspecialchars($row['gender']); ?></td>
    <td><?php echo htmlspecialchars($row['department']); ?></td>
    <td><?php echo $row['semester']; ?></td>
    <td><?php echo htmlspecialchars($row['address']); ?></td>
    <td><?php echo $row['admission_date']; ?></td>
    <td>
    <a href="edit.php?id=<?php echo $row['id']; ?>"
   class="btn btn-warning btn-sm">
   Edit
</a>
       <a href="delete.php?id=<?php echo $row['id']; ?>"
   class="btn btn-danger btn-sm"
   onclick="return confirm('Are you sure you want to delete this student?');">
   Delete
</a>
    </td>
</tr>

<?php
}
?>

</tbody>


            </table>

        </div>
    </div>


<!-- Add Student Modal -->
<div class="modal fade" id="addStudentModal" tabindex="-1">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Add New Student</h5>
                <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <form action="add.php" method="POST">

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="full_name"
                                   class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Roll Number</label>
                            <input type="text" name="roll_number"
                                   class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email"
                                   class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone"
                                   class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-select">
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Department</label>
                            <input type="text" name="department"
                                   class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Semester</label>
                            <input type="number" name="semester"
                                   class="form-control" min="1" max="8">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Admission Date</label>
                            <input type="date" name="admission_date"
                                   class="form-control">
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Address</label>
                            <textarea name="address"
                                      class="form-control"></textarea>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button"
                                class="btn btn-secondary"
                                data-bs-dismiss="modal">
                            Close
                        </button>

                        <button type="submit" class="btn btn-success">
                            Save Student
                        </button>
                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>

<script>
$(document).ready(function() {
    $('#studentTable').DataTable();
});
</script>

</body>
</html>