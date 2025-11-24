<?php include "head.php"; ?>

<div class="row">
    <div class="w-30"></div>
    <div class="w-30">
        <div class="card mt-100 p-15 bg-secondary">
            <div class="text-center text-secondary h5">Forgot Password</div>
            <form action="../html/managerForgotPassword1.php" method="POST">
                <div class="form-group mt-10">
                    <input type="email" name="email" id="email" class="form-control p-5 bg-secondary" placeholder="" required>
                    <label for="email" class="form-label p-5">Enter Email</label>
                </div>
                
                <input type="submit" value="Send Otp" class="btn bg-primary text-white p-5 mt-15">
                

            </form>
        </div>
    </div>
    <div class="w-30"></div>
</div>