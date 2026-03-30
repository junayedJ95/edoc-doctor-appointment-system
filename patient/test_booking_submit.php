<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['usertype'] != 'p') {
    header("location: ../login.php");
    exit();
}

include("../connection.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $test_id = $_POST['test_id'];
    $test_date = $_POST['test_date'];
    $test_time = $_POST['test_time'];
    $useremail = $_SESSION['user'];

    // Get patient id
    $userrow = $database->query("SELECT * FROM patient WHERE pemail='$useremail'");
    if ($userrow && $userrow->num_rows > 0) {
        $userfetch = $userrow->fetch_assoc();
        $userid = $userfetch["pid"];
    }

    // Insert booking into patient_tests
    $insert_query = $database->query("
        INSERT INTO patient_tests (pid, test_id, test_date, test_time, status) 
        VALUES ($userid, $test_id, '$test_date', '$test_time', 'Booked')
    ");

    if ($insert_query) {
        $_SESSION['success'] = "Test booked successfully!";
        header("location: my_tests.php");
        exit();
    } else {
        $_SESSION['error'] = "Error booking test!";
        header("location: test_booking.php");
        exit();
    }
} else {
    header("location: test_booking.php");
}
?>
