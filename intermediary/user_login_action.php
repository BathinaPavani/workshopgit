<?php include("../dbConn.php") ?>
<?php SESSION_start(); ?>
<?php 
$email = $_POST['email'];
$password = $_POST['password'];
$sql = "select * from users where email='".$email."' and password='".$password."' ";
$results = $conn->query($sql);
$sql3 = "select * from users where email='".$email."' and password='".$password."'";
$results3 = $conn->query($sql3);

if($results ->num_rows == 0){
    $url = "msg.php?msg=Invalid Login Details&color=text-danger";
    header("Location:".$url);
}elseif($results3->num_rows > 0) { 
    while($row = $results3->fetch_assoc()) {
        $_SESSION["role"] = 'user';
        $_SESSION["user_id"] = $row["user_id"];
        $url = "../user/user_home.php";
        header("Location:".$url);
    }
}
else{
    $url = "../common/msg.php?msg=Invalid Login Details&color=text-danger";
    header("Location:".$url);
}



?>

