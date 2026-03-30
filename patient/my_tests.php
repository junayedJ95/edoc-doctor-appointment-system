<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['usertype'] != 'p') {
    header("location: ../login.php");
    exit();
}

include("../connection.php");

$useremail = $_SESSION['user'];

// Get the logged-in patient's details
$userrow = $database->query("SELECT * FROM patient WHERE pemail='$useremail'");
if ($userrow && $userrow->num_rows > 0) {
    $userfetch = $userrow->fetch_assoc();
    $userid = $userfetch["pid"];
}

// Fetch all booked tests for the patient
$tests_query = $database->query("
    SELECT hospital_tests.test_name, patient_tests.test_date, patient_tests.test_time, patient_tests.status
    FROM patient_tests
    INNER JOIN hospital_tests ON patient_tests.test_id = hospital_tests.test_id
    WHERE patient_tests.pid = $userid
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Booked Tests</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h1 class="text-center my-4">My Booked Tests</h1>

        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Test Name</th>
                    <th>Test Date</th>
                    <th>Test Time</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($tests_query && $tests_query->num_rows > 0): ?>
                    <?php while ($test = $tests_query->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($test['test_name']); ?></td>
                            <td><?php echo htmlspecialchars($test['test_date']); ?></td>
                            <td><?php echo htmlspecialchars($test['test_time']); ?></td>
                            <td>
                                <span class="badge bg-info text-dark">
                                    <?php echo htmlspecialchars($test['status']); ?>
                                </span>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center">No tests booked yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
