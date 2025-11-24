<?php include("../dbConn.php") ?>
<?php 
    include("../QueryResult/Registrations.php");

    $order_id = $_POST['order_id'];

    $reg = new Registrations();
    $url = $reg->mark_order_dispatched($order_id);
    header("Location:" . $url);
?>