<?php include "head.php"; ?>

<?php 
$email = $_POST['email'];
$otp = $_POST['otp'];
$otp2 = $_POST['otp2'];
if($otp!=$otp2){
    $url =  "../html/msg.php?msg=Invalid OTP ,  check your otp&color=text-danger";
    header("Location:".$url);
}

?>
<div class="row">
    <div class="w-30"></div>
    <div class="w-30">
        <div class="card mt-100 p-15 bg-secondary">
            <div class="text-center text-secondary h5">Enter New  Password</div>
            <form action="../html/managerforgotPassword3.php" method="POST">
                <input type="hidden" name="email" value="<?php echo $email ?>">
                <div class="form-group mt-10">
                    <input type="password" name="password" id="otp2" class="form-control p-5 bg-secondary" placeholder="" required>
                    <label for="email" class="form-label p-5">Enter Password</label>
                </div>
                
                <input type="submit" value="Change Password" class="btn bg-primary text-white p-5 mt-15">
                

            </form>
        </div>
    </div>
    <div class="w-30"></div>
</div>