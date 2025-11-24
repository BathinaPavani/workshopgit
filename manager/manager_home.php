<?php
include("../dbConn.php");
include("head.php");

// session
if (!isset($_SESSION['manager_id'])) {
    header("Location: login.php");
    exit();
}
$manager_id = $_SESSION['manager_id'];

// Get low stock count safely
$low_stock = 0;
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM product_availability WHERE manager_id = ? AND quantity < 10");
if ($stmt) {
    $stmt->bind_param("i", $manager_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $low_stock = $result->fetch_assoc()['total'] ?? 0;
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Low Stock Alert</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f7fb;
            margin: 0;
            padding: 0;
            text-align: center;
        }
        header {
            background: #e74c3c;
            color: white;
            padding: 20px;
            font-size: 24px;
        }
        .card {
            width: 300px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .card h2 {
            color: #333;
            margin-bottom: 10px;
        }
        .card p {
            font-size: 40px;
            color: #e74c3c;
            font-weight: bold;
            margin: 10px 0;
        }
        #low-stock-alert {
            display: none;
            background: #e74c3c;
            color: white;
            padding: 15px;
            font-weight: bold;
        }
        footer {
            margin-top: 40px;
            background: #34495e;
            color: white;
            padding: 10px;
            font-size: 14px;
        }
    </style>
</head>
<body>

<!-- Page header -->
<header>⚠️ Low Stock Alert</header>

<!-- Card displaying the current low stock count -->
<div class="card">
    <h2>Low Stock Items</h2>
    <p><?= htmlspecialchars($low_stock) ?></p> <!-- Display the safe PHP value -->
    <small>Products with less than 10 units in stock</small>
</div>

<!-- Dynamic alert box for AJAX updates -->
<div id="low-stock-alert"></div>

<script>

// JAVASCRIPT DYNAMIC LOW STOCK CHECK
function checkLowStock() {
    // Create a new AJAX request
    const xhr = new XMLHttpRequest();

    // Send GET request to check_low_stock.php with manager_id as query parameter
    xhr.open("GET", "check_low_stock.php?manager_id=<?= $manager_id ?>", true);

    // Handle the server response
    xhr.onload = function () {
        if (xhr.status === 200) {
            // Convert the response text to an integer (number of low stock items)
            const count = parseInt(xhr.responseText);

            // Get reference to the alert box div
            const alertBox = document.getElementById("low-stock-alert");

            // Show alert if there are low stock items
            if (count > 0) {
                alertBox.style.display = "block"; // Make alert visible
                alertBox.innerHTML = `⚠️ Warning: ${count} product(s) are running low on stock!`; // Set alert text
            } else {
                // Hide alert if no low stock items
                alertBox.style.display = "none";
            }
        }
    };

    // Send the AJAX request
    xhr.send();
}

// Perform initial low stock check on page load
checkLowStock();

// Repeat check every 10 seconds to keep alert up-to-date
setInterval(checkLowStock, 10000);
</script>

<!-- Footer -->
<footer>&copy; <?= date("Y") ?> Inventory System</footer>

</body>
</html>