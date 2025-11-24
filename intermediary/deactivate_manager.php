<?php include("../dbConn.php") ?>
<?php 
    include("../QueryResult/Registrations.php");

    $manager_id = $_GET['manager_id'];

    $reg = new Registrations();
    $url = $reg->toggle_manager_status($manager_id);
    header("Location:" . $url);
?>
