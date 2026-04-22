<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$search = "";
$result = null;

// Search
if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $search = trim($_GET['search']);
    $sql = "SELECT * FROM members WHERE name LIKE ? OR mobile LIKE ? ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $searchTerm = "%" . $search . "%";
    $stmt->bind_param("ss", $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql = "SELECT * FROM members ORDER BY id DESC";
    $result = $conn->query($sql);
}

// Summary
$summaryQuery = "SELECT 
    SUM(total_bill) AS total_bill_sum,
    SUM(paid_amount) AS total_paid_sum,
    SUM(due_amount) AS total_due_sum
    FROM members";
$summaryResult = $conn->query($summaryQuery);
$summary = $summaryResult->fetch_assoc();

$totalBill = $summary['total_bill_sum'] ?? 0;
$totalPaid = $summary['total_paid_sum'] ?? 0;
$totalDue = $summary['total_due_sum'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bismillah Drug House - Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard-wrapper">

    <div class="topbar">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?> 👋</h2>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="summary-cards">
        <div class="card card1">
            <h3>Total Bill</h3>
            <p>৳ <?php echo number_format($totalBill, 2); ?></p>
        </div>
        <div class="card card2">
            <h3>Total Paid</h3>
            <p>৳ <?php echo number_format($totalPaid, 2); ?></p>
        </div>
        <div class="card card3">
            <h3>Total Due</h3>
            <p>৳ <?php echo number_format($totalDue, 2); ?></p>
        </div>
    </div>

    <!-- Add Member -->
    <div class="section-box">
        <h3>Add New Member</h3>
        <form method="POST" action="add_member.php">
            <div class="form-grid">
                <input type="text" name="name" placeholder="Member Name" required>
                <input type="text" name="mobile" placeholder="Mobile Number" required>
                <input type="text" name="address" placeholder="Address" required>
                <input type="number" step="0.01" name="total_bill" placeholder="Total Bill" required>
                <input type="number" step="0.01" name="paid_amount" placeholder="Paid Amount" required>
            </div>
            <button type="submit">Add Member</button>
        </form>
    </div>

    <!-- Search -->
    <div class="section-box">
        <h3>Search Member</h3>
        <form method="GET" class="search-form" action="dashboard.php">
            <input type="text" name="search" placeholder="Search by name or mobile..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit">Search</button>
        </form>
    </div>

    <!-- Member Records -->
    <div class="section-box">
        <h3>Member Records</h3>
        <div class="table-wrapper">
            <table border="1" cellpadding="10" cellspacing="0" width="100%">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Mobile</th>
                    <th>Address</th>
                    <th>Total Bill</th>
                    <th>Paid</th>
                    <th>Due</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>

                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['mobile']); ?></td>
                        <td><?php echo htmlspecialchars($row['address']); ?></td>
                        <td>৳ <?php echo number_format($row['total_bill'], 2); ?></td>
                        <td>৳ <?php echo number_format($row['paid_amount'], 2); ?></td>
                        <td>৳ <?php echo number_format($row['due_amount'], 2); ?></td>
                        <td><?php echo $row['created_at']; ?></td>
                        <td>
                            <a class="action-btn edit-btn" href="./edit_member.php?id=<?php echo $row['id']; ?>">Edit</a>
                            <a class="action-btn delete-btn" href="./delete_member.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure to delete this member?')">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9">No member records found.</td>
                    </tr>
                <?php endif; ?>
            </table>
        </div>
    </div>

    <div class="footer-note">
        Bismillah Drug House | Advanced Pharmacy Management System
    </div>

</div>

</body>
</html>