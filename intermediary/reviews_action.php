<?php include("../head.php") ?>
<?php include("../dbConn.php") ?>

<?php include("../QueryResult/Registrations.php") ?>
<?php session_start(); ?>

<?php
$user_id = $_SESSION['user_id'];
$rating = $_POST['rating'];
$review = $_POST['review'];
$order_id = $_POST['order_id'];

$registration = new Registrations();
$msg = $registration->add_review($user_id, $rating, $review, $order_id);

$url = "../common/msg.php?msg=" . urlencode($msg);
header("Location:".$url);
?>