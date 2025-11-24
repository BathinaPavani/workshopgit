<?php include("../common/head.php") ?>
<?php include("../dbConn.php") ?>
<?php 
    include("../QueryResult/Registrations.php");

    $product_availability_id = $_POST['product_availability_id'];
    $user_id = $_SESSION['user_id'];
    $manager_id = $_POST['manager_id'];
    $quantity = $_POST['quantity'];

    $reg = new Registrations();
    $url = $reg->add_to_cart($user_id, $manager_id, $product_availability_id, $quantity);
    header("Location:".$url);
?>