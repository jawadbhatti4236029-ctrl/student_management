
<?php
include 'db.php';

$id = intval($_GET['id'] ?? 0);

$stmt = mysqli_prepare($conn, "SELECT * FROM students WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$student = mysqli_fetch_assoc($result);

if (!$student) {
    die("Student not found");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = $_POST['full_name'];
    $roll_number = $_POST['roll_number'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $department = $_POST['department'];
    $semester = intval($_POST['semester']);
    $address = $_POST['address'];
    $admission_date = $_POST['admission_date'];

    $sql = "UPDATE students SET
    full_name = ?, roll_number = ?, email = ?,
    phone = ?, gender = ?, department = ?,
    semester = ?, address = ?, admission_date = ?
    WHERE id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssssssissi",
        $full_name,
        $roll_number,
        $email,
        $phone,
        $gender,
        $department,
        $semester,
        $address,
        $admission_date,
        $id
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php");
        exit();
    } else {
        echo "Update failed";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-warning">
            <h3>Edit Student Record</h3>
        </div>

        <div class="card-body">

            <form method="POST">

                <label>Full Name</label>
                <input type="text" name="full_name"
                       class="form-control mb-3"
                       value="<?php echo htmlspecialchars($student['full_name']); ?>"
                       required>

                <label>Roll Number</label>
                <input type="text" name="roll_number"
                       class="form-control mb-3"
                       value="<?php echo htmlspecialchars($student['roll_number']); ?>"
                       required>

                <label>Email</label>
                <input type="email" name="email"
                       class="form-control mb-3"
                       value="<?php echo htmlspecialchars($student['email']); ?>">

                <label>Phone</label>
                <input type="text" name="phone"
                       class="form-control mb-3"
                       value="<?php echo htmlspecialchars($student['phone']); ?>">

                <label>Gender</label>
                <select name="gender" class="form-select mb-3">
                    <option value="Male"
                        <?php if($student['gender']=="Male") echo "selected"; ?>>
                        Male
                    </option>

                    <option value="Female"
                        <?php if($student['gender']=="Female") echo "selected"; ?>>
                        Female
                    </option>
                </select>

                <label>Department</label>
                <input type="text" name="department"
                       class="form-control mb-3"
                       value="<?php echo htmlspecialchars($student['department']); ?>">

                <label>Semester</label>
                <input type="number" name="semester"
                       class="form-control mb-3"
                       value="<?php echo $student['semester']; ?>">

                <label>Address</label>
                <textarea name="address"
                          class="form-control mb-3"><?php echo htmlspecialchars($student['address']); ?></textarea>

                <label>Admission Date</label>
                <input type="date" name="admission_date"
                       class="form-control mb-3"
                       value="<?php echo $student['admission_date']; ?>">

                <button type="submit" class="btn btn-success">
                    Update Student
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Back
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>