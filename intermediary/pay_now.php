<?php include("../dbConn.php") ?>
<?php include("../QueryResult/Registrations.php"); ?>

<?php 
$order_id = $_POST['order_id'];
$payment_type = $_POST['payment_type'];
$card_number = $_POST['card_number'];
$holder_name = $_POST['holder_name'];
$cvv = $_POST['cvv'];
$expiry_date = $_POST['expiry_date'];
$total_price = $_POST['total_price'];

$reg = new Registrations();
$url = $reg->process_payment($order_id, $payment_type, $card_number, $holder_name, $cvv, $expiry_date, $total_price);
header("Location:" . $url);
?>