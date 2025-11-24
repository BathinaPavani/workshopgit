<?php include "../dbConn.php"; ?>
<?php 
    include("../QueryResult/Registrations.php");

    $order_id = $_POST['order_id'];
    $payment_id = $_POST['payment_id'];

    $reg = new Registrations();
    $url = $reg->cancel_order($order_id, $payment_id);
    header("Location:" . $url);
?>