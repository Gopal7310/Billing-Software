<?php
session_start();
include "includes/db.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Total Products
$product = mysqli_query($conn, "SELECT COUNT(*) AS total FROM products");
$product_count = mysqli_fetch_assoc($product);

// Total Customers
$customer = mysqli_query($conn, "SELECT COUNT(*) AS total FROM customers");
$customer_count = mysqli_fetch_assoc($customer);

// Total Bills
$bill = mysqli_query($conn, "SELECT COUNT(*) AS total FROM bills");
$bill_count = mysqli_fetch_assoc($bill);

// Total Sales
$sales = mysqli_query($conn, "SELECT SUM(total_amount) AS total FROM bills");
$sales_total = mysqli_fetch_assoc($sales);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="CSS/dashboard.css">
</head>
<body>

<div class="sidebar">

    <h2>Traders Billing</h2>

    <a href="dashboard.php">Dashboard</a>
    <a href="products.php">Products</a>
    <a href="customers.php">Customers</a>
    <a href="create_bill.php">Billing</a>
    <a href="stock.php">Stock</a>
    <a href="reports.php">Reports</a>
    <a href="profile.php">Profile</a>
    <a href="suppliers.php">Suppliers</a>
    <a href="purchases.php">Purchases</a>
    <a href="company_settings.php">Company Settings</a>
    <a href="backup/backup.php">Backup & Restore</a>
    <a href="logout.php">Logout</a>

</div>

<div class="main">

    <div class="topbar">
        <h1>Welcome, <?php echo $_SESSION['admin_name']; ?></h1>
    </div>

    <div class="cards">

        <div class="card">
            <h3>Total Products</h3>
            <h1><?php echo $product_count['total']; ?></h1>
        </div>

        <div class="card">
            <h3>Total Customers</h3>
            <h1><?php echo $customer_count['total']; ?></h1>
        </div>

        <div class="card">
            <h3>Total Bills</h3>
            <h1><?php echo $bill_count['total']; ?></h1>
        </div>

        <div class="card">
            <h3>Total Sales</h3>
            <h1>₹<?php echo $sales_total['total'] ?? 0; ?></h1>
        </div>

    </div>

</div>

</body>
</html>