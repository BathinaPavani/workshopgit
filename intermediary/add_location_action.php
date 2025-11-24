<?php include("../QueryResult/Registrations.php") ?>

<?php 
$location_name = $_POST['location_name'];
$zipcode = $_POST['zipcode'];
$registration = new Registrations();
$msg = $registration->add_location($location_name, $zipcode);
$url =  "../common/add_location.php";
header("Location:".$url);
?>