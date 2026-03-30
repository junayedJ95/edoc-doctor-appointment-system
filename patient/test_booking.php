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

// Fetch all available tests with prices
$tests_query = $database->query("SELECT * FROM hospital_tests");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book a Test</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f5f7fa;
        }
        .container {
            max-width: 700px;
            margin-top: 50px;
            background-color: white;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #007bff;
        }
        label {
            font-weight: bold;
            color: #333;
        }
        .test-options {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Book a Test</h1>
        <form action="test_booking_submit.php" method="POST" onsubmit="return confirm('Are you sure you want to book this test?');">
            <div class="mb-3">
                <label for="test">Choose a Test:</label>
                <select name="test_id" id="test" class="form-select" required onchange="showPrice()">
                    <option value="" selected disabled>Select a Test</option>
                    <?php while ($test = $tests_query->fetch_assoc()): ?>
                        <option value="<?php echo $test['test_id']; ?>" data-price="<?php echo $test['test_price']; ?>">
                            <?php echo htmlspecialchars($test['test_name']); ?> - BDT<?php echo $test['test_price']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="date">Select Date:</label>
                <input type="date" name="test_date" id="date" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="time">Select Time Slot:</label>
                <select name="test_time" id="time" class="form-select" required>
                    <option value="" selected disabled>Select a Time Slot</option>
                    <option value="08:00 AM - 10:00 AM">08:00 AM - 10:00 AM</option>
                    <option value="10:00 AM - 12:00 PM">10:00 AM - 12:00 PM</option>
                    <option value="02:00 PM - 04:00 PM">02:00 PM - 04:00 PM</option>
                    <option value="04:00 PM - 06:00 PM">04:00 PM - 06:00 PM</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Test Price:</label>
                <p id="test-price" class="text-info">0.00BDT</p>
            </div>

            <button type="submit" class="btn btn-primary w-100">Book Test</button>
        </form>
    </div>

    <script>
        function showPrice() {
            const testSelect = document.getElementById('test');
            const selectedTest = testSelect.options[testSelect.selectedIndex];
            const price = selectedTest.getAttribute('data-price');
            document.getElementById('test-price').innerText = "BDT" + price;
        }
    </script>
</body>
</html>
