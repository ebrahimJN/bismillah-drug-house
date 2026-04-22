<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// URL থেকে id নিতে হবে
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = (int) $_GET['id'];

// আগের data load
$stmt = $conn->prepare("SELECT * FROM members WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows != 1) {
    header("Location: dashboard.php");
    exit();
}

$row = $result->fetch_assoc();
$message = "";

// Form submit হলে update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $mobile = trim($_POST['mobile']);
    $address = trim($_POST['address']);
    $total_bill = (float) $_POST['total_bill'];
    $paid_amount = (float) $_POST['paid_amount'];

    // paid বেশি হলে total পর্যন্ত limit
    if ($paid_amount > $total_bill) {
        $paid_amount = $total_bill;
    }

    $due_amount = $total_bill - $paid_amount;

    $updateStmt = $conn->prepare("UPDATE members SET name=?, mobile=?, address=?, total_bill=?, paid_amount=?, due_amount=? WHERE id=?");
    $updateStmt->bind_param("sssdddi", $name, $mobile, $address, $total_bill, $paid_amount, $due_amount, $id);

    if ($updateStmt->execute()) {
        header("Location: dashboard.php");
        exit();
    } else {
        $message = "<div style='color:red; text-align:center;'>Update failed. Please try again.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Member</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="auth-container">
    <div class="logo-box">
        <div class="logo-circle">✏️</div>
        <h1>Edit Member</h1>
        <p>Update pharmacy customer information</p>
    </div>

    <?php echo $message; ?>

    <form method="POST" action="">
        <input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" placeholder="Member Name" required>
        <input type="text" name="mobile" value="<?php echo htmlspecialchars($row['mobile']); ?>" placeholder="Mobile Number" required>
        <input type="text" name="address" value="<?php echo htmlspecialchars($row['address']); ?>" placeholder="Address" required>
        <input type="number" step="0.01" name="total_bill" value="<?php echo $row['total_bill']; ?>" placeholder="Total Bill" required>
        <input type="number" step="0.01" name="paid_amount" value="<?php echo $row['paid_amount']; ?>" placeholder="Paid Amount" required>
        <button type="submit">Update Member</button>
    </form>

    <p style="text-align:center; margin-top:15px;">
        <a href="dashboard.php">← Back to Dashboard</a>
    </p>
</div>

</body>
</html>