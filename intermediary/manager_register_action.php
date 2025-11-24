<?php include("../head.php") ?>
<?php include("../dbConn.php") ?>

<?php include("../QueryResult/Registrations.php") ?>



<?php 
$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$password = $_POST['password'];
$state = $_POST['state'];
$city = $_POST['city'];
$zipcode = $_POST['zipcode'];
$address = $_POST['address'];
$location_id = $_POST['location_id'];
$registration = new Registrations();
$msg = $registration->manager_registration($first_name, $last_name, $phone, $email, $password, $state, $city, $zipcode, $address, $location_id);
$url =  "../common/msg.php?msg=".$msg."&color=text-success";
header("Location:".$url);
?>