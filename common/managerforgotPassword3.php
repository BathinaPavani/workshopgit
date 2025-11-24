<?php include "head.php"; ?>
<?php include "../dbConn.php"; ?>

<?php 

 $email = $_POST['email'];
 $password = $_POST['password'];
 $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
 $sql  = "update managers set password='".$hashedPassword."' where email='".$email."'";
 if($conn->query($sql)==TRUE){
    $url =  "../html/msg.php?msg=Password Changed Successfully&color=text-success";
    header("Location:".$url);
}else{
    $url =  "../html/msg.php?msg=Something Went Wrong&color=text-danger";
    header("Location:".$url);
}
?>