<?php include "../common/head.php"; ?>
<?php include "../intermediary/manager_login_action.php";?>


<script>
    function validateManagerLoginForm() {
        let email = document.getElementById("email").value.trim();
        let password = document.getElementById("password").value.trim();

        let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/; 

        if (email === "" || password === "") {
            alert("Both email and password are required!");
            return false;
        }

        if (!emailPattern.test(email)) {
            alert("Please enter a valid email address.");
            return false;
        }

        return true;
    }

    document.querySelector("form").onsubmit = validateManagerLoginForm;
</script>

<div class="row">
    <div class="w-30"></div>
    <div class="w-30">
        <div class="card mt-100 p-15 bg-secondary">
            <div class="text-center text-secondary h5">Manager Login</div>
            <form action="../intermediary/manager_login_action.php" method="POST">
                <div class="form-group mt-10">
                    <input type="email" name="email" id="email" class="form-control p-5 bg-secondary" placeholder="" required>
                    <label for="email" class="form-label p-5">Enter Email</label>
                </div>
                <div class="form-group mt-25">
                    <input type="password" name="password" id="password" class="form-control p-5 bg-secondary" placeholder="" required>
                    <label for="password" class="form-label p-5">Password</label>
                </div>
                <input type="submit" value="Login" class="btn bg-primary text-white p-5 mt-15">
                <div class="text-center mt-5">If you don't have account click here to register..
                    <a href="manager_register.php" class="btn bg-primary text-white p-5 mt-5 ">Register</a></div>
                           <a href="../html/managerForgotPassword.php">Forgot Password</a>

            </form>
        </div>
    </div>
    <div class="w-30"></div>
</div>



