<?php include "../common/head.php"; ?>
<?php include "../intermediary/admin_login_action.php";?>


<div class="row">
    <div class="w-10"></div>
    <div class="w-30 mt-100 ">
        <div class="card mt-100 p-15 bg-secondary">
            <div class="text-center text-secondary h5">Admin Login</div>
            <form action="../intermediary/admin_login_action.php" method="POST">
                <div class="form-group mt-50">
                    <input type="text" name="userName" id="userName" class="form-control p-5 bg-secondary" placeholder="" required>
                    <label for="UserName" class="form-label p-5">UserName</label>
                </div>
                <div class="form-group mt-25">
                    <input type="password" name="password" id="password" class="form-control p-5 bg-secondary" placeholder="" required>
                    <label for="UserName" class="form-label p-5">Password</label>
                </div>
                <input type="submit" value="Login" class="btn bg-primary text-white p-5 mt-15">
            </form>
        </div>
    </div>
    <div class="w-60">
    </div>
</div>



