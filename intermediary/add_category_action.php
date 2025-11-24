<?php include("../QueryResult/Registrations.php") ?>
<?php 


$category_name = $_POST['category_name'];
$registration = new Registrations();
$msg = $registration->add_category($category_name);
$url =  "../common/add_category.php";
header("Location:".$url);
?>