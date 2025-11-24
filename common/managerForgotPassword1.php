<?php include "head.php"; ?>

<?php 
include("../dbConn.php");

$email= $_POST['email'];


$sql = "SELECT * FROM managers WHERE email = '$email'";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    // No user found
    $url = "../html/msg.php?msg=This  Email not registered&color=text-danger";
    header("Location:" . $url);
    exit();
}

require '../includes/PhpMailer.php';
require '../includes/SMTP.php';
require '../includes/Exception.php';


use PhpMailer\PhpMailer\PhpMailer;
use PhpMailer\PhpMailer\SMTP;
use PhpMailer\PhpMailer\Exception;

$mail = new PhpMailer();

$mail->isSMTP();
$mail->Host = "smtp.gmail.com";
$mail->SMTPAuth = "true";
$mail->SMTPSecure = "tls";
$mail->Port = "587";
$mail->Username = "gm6714gm@gmail.com";
$mail->Password = "vutu zbbc ekhi euxi";
$mail->Subject = "Password Reset OTP - Inventory System" ;

$mail->setFrom("gm6714gm@gmail.com");
$mail->isHTML(true);
$mail->addAddress($email);
$otp = rand(100000, 999999);
$mail->Body = "
        <h2>Welcome to Inventory!</h2>
        <p>Use the following OTP to reset your password:</p>
        <h3 style='color:blue;'>$otp</h3>
    ";
if($mail->send()){?>
        <div id="body">
         <b><div class="text-center" style="color:chartreuse;"><?php echo 'Mail Sent';?></div></b>  
          <?php }else{
    echo'error';
  }
    $mail->smtpClose();
?>


<div class="row">
    <div class="w-30"></div>
    <div class="w-30">
        <div class="card mt-100 p-15 bg-secondary">
            <div class="text-center text-secondary h5">Forgot Password</div>
            <form action="../html/managerForgotPassword2.php" method="POST">
                <input type="hidden" name="email" value="<?php echo $email ?>">
                <input type="hidden" name="otp" value="<?php echo $otp ?>">
                <div class="form-group mt-10">
                    <input type="number" name="otp2" id="otp2" class="form-control p-5 bg-secondary" placeholder="" required>
                    <label for="email" class="form-label p-5">Enter OTP</label>
                </div>
                
                <input type="submit" value="Verify OTP" class="btn bg-primary text-white p-5 mt-15">
                

            </form>
        </div>
    </div>
    <div class="w-30"></div>
</div>