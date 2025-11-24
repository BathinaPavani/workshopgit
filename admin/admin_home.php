<?php include "../common/head.php"; ?>
<?php include "../dbConn.php"; ?>

<?php 
echo $_SESSION['role'];
?>
<html>
<head>
    <title>Sales Summary</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        /* margin: 10px; */
        text-align: center;
    }
    h2, h3 {
        color: #333;
    }
    form {
        margin-bottom: 20px;
    }
    label {
        margin-right: 10px;
    }
    input[type="datetime-local"], input[type="submit"] {
        padding: 8px;
        margin-right: 20px;
    }
    table {
        width: 80%;
        border-collapse: collapse;
        margin: 20px auto; /* Center table horizontally */
    }
    th, td {
        padding: 12px 15px;
        border: 1px solid #aaa;
        text-align: left;
    }
    th {
        background-color: #f2f2f2;
    }
</style>
</head>
<body>

<h2>Sales Summary Report</h2>

<!-- Form to select a start and end date for the sales summary -->
<form method="POST" action="">
    <label for="start_date">Start Date and Time:</label>
    <input type="datetime-local" name="start_date" required>

    <label for="end_date">End Date and Time:</label>
    <input type="datetime-local" name="end_date" required>

    <input type="submit" name="submit" value="Get Summary">
</form>
</html>

<?php
// Check if the form was submitted
if (isset($_POST['submit'])) {  

    // Get the start and end dates entered by the user
    $start = $_POST['start_date'];
    $end = $_POST['end_date'];         

    // Convert to correct date-time format for MySQL
    $startFormatted = date("Y-m-d H:i:s", strtotime($start));
    $endFormatted = date("Y-m-d H:i:s", strtotime($end));
//overall sales summary
    $summaryQuery = 
    " SELECT 
            COUNT(DISTINCT o.order_id) AS total_orders,          -- total number of unique orders
            SUM(oi.quantity) AS total_items_sold,                -- total number of items sold
            SUM(oi.quantity * pa.price) AS total_revenue         -- total revenue (quantity × price)
        FROM orders o
        JOIN order_items oi ON o.order_id = oi.order_id
        JOIN product_availability pa ON oi.product_availability_id = pa.product_availability_id
        WHERE STR_TO_DATE(o.date, '%Y-%m-%d %H:%i:%s') BETWEEN ? AND ?
    ";     

    // Prepare and run the query safely using parameters
    $stmt = $conn->prepare($summaryQuery);
    $stmt->bind_param("ss", $startFormatted, $endFormatted);
    $stmt->execute();
    $result = $stmt->get_result();
    $summary = $result->fetch_assoc();

    // Show overall summary in a table
    echo "<h3 style=text-align:center>Summary from <em>$startFormatted</em> to <em>$endFormatted</em></h3>";
    echo "<table style=text-align:center>
            <tr>
                <th>Total Orders</th>
                <th>Total Items Sold</th>
                <th>Total Revenue</th>
            </tr>
            <tr>
                <td>" . ($summary['total_orders'] ?? 0) . "</td>
                <td>" . ($summary['total_items_sold'] ?? 0) . "</td>
                <td>$" . number_format($summary['total_revenue'] ?? 0, 2) . "</td>
            </tr>
        </table>";

    $itemsQuery = " SELECT 
            p.product_name,                                     -- product name
            SUM(oi.quantity) AS total_quantity,                 -- total quantity sold
            SUM(oi.quantity * pa.price) AS total_revenue        -- total revenue per product
        FROM orders o
        JOIN order_items oi ON o.order_id = oi.order_id
        JOIN product_availability pa ON oi.product_availability_id = pa.product_availability_id
        JOIN products p ON pa.product_id = p.product_id
        WHERE STR_TO_DATE(o.date, '%Y-%m-%d %H:%i:%s') BETWEEN ? AND ?
        GROUP BY p.product_id                                  -- group results by product
        ORDER BY total_quantity DESC                           -- sort by most sold
    ";

    // Prepare and run the item-wise query
    $stmt2 = $conn->prepare($itemsQuery);
    $stmt2->bind_param("ss", $startFormatted, $endFormatted);
    $stmt2->execute();
    $itemsResult = $stmt2->get_result();

    // Show item-wise summary in a table
    echo "<h3>Items Sold</h3>";
    echo "<table>
            <tr>
                <th>Product Name</th>
                <th>Total Quantity Sold</th>
                <th>Total Revenue</th>
            </tr>";

    // Loop through each product and display its sales details
    while ($item = $itemsResult->fetch_assoc()) {
        echo "<tr>
                <td>{$item['product_name']}</td>
                <td>{$item['total_quantity']}</td>
                <td>$" . number_format($item['total_revenue'], 2) . "</td>
              </tr>";
    }

    echo "</table>";
}
?>
