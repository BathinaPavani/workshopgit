<?php include ("dbConn.php") ?>
<?php SESSION_start(); ?>
<?php 
$userName = $_POST['userName'];
$password = $_POST['password'];


if($userName=='admin' && $password=='admin' ){
    $_SESSION['role'] = 'admin';
    $url = "../admin/admin_home.php";
    header("Location:".$url);
}else{
    $url = "../common/msg.php?msg=Invalid Login Details&color=text-danger";
    header("Location:".$url);
}
?>