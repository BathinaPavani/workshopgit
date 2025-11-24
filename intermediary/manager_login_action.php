<?php include("../common/head.php") ?>
<?php include("../dbConn.php") ?>
<?php 
    include("../QueryResult/Registrations.php");

    $email = $_POST['email'];
    $password = $_POST['password'];

    $reg = new Registrations();
    $url = $reg->manager_login($email, $password);
    header("Location:".$url);
?>