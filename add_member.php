<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $mobile = trim($_POST['mobile']);
    $address = trim($_POST['address']);
    $total_bill = (float)$_POST['total_bill'];
    $paid_amount = (float)$_POST['paid_amount'];

    if ($paid_amount > $total_bill) {
        $paid_amount = $total_bill;
    }

    $due_amount = $total_bill - $paid_amount;

    $stmt = $conn->prepare("INSERT INTO members (name, mobile, address, total_bill, paid_amount, due_amount) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssddd", $name, $mobile, $address, $total_bill, $paid_amount, $due_amount);

    if ($stmt->execute()) {
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Failed to add member.";
    }
}
?>