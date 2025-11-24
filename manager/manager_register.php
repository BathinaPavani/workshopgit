<?php include "../common/head.php"; ?>
<?php include "../dbConn.php"; ?>

<?php include "../intermediary/manager_register_action.php";?>


<script>
    function validateManagerForm() {
        let location = document.getElementById("location_id").value.trim();
        let firstName = document.getElementById("first_name").value.trim();
        let lastName = document.getElementById("last_name").value.trim();
        let phone = document.getElementById("phone").value.trim();
        let email = document.getElementById("email").value.trim();
        let password = document.getElementById("password").value.trim();
        let state = document.getElementById("state").value.trim();
        let city = document.getElementById("city").value.trim();
        let zipcode = document.getElementById("zipcode").value.trim();
        let address = document.getElementById("address").value.trim();

        let phonePattern = /^[0-9]{10}$/; // Ensures a 10-digit phone number
        let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/; // Basic email validation
        let zipcodePattern = /^[0-9]{5,6}$/; // 5-6 digit Zip Code

        if (location === "") {
            alert("Please select a location.");
            return false;
        }

        if (firstName === "" || lastName === "" || phone === "" || email === "" || password === "" || state === "" || city === "" || zipcode === "" || address === "") {
            alert("All fields are required!");
            return false;
        }

        if (!phonePattern.test(phone)) {
            alert("Please enter a valid 10-digit phone number.");
            return false;
        }

        if (!emailPattern.test(email)) {
            alert("Please enter a valid email address.");
            return false;
        }

        if (password.length < 6) {
            alert("Password must be at least 6 characters long.");
            return false;
        }

        if (!zipcodePattern.test(zipcode)) {
            alert("Please enter a valid Zip Code (5-6 digits).");
            return false;
        }

        return true;
    }

    document.querySelector("form").onsubmit = validateManagerForm;
</script>

<?php 
$sql = "select * from locations";
$locations= $conn->query($sql);

?>

<div class="row">
    <div class="w-30"></div>
    <div class="w-35">
        <div class="card mt-30 p-15 bg-secondary">
            <form action="../intermediary/manager_register_action.php" method="post">
                <div class="text-center text-secondary h5">Manager Registration</div>
                    <div class="form-group mt-25">
                        <label class="form-label p-5"></label>
                        <select name="location_id" id="location_id" class="form-control p-5 bg-secondary" placeholder="" required>>
                            <option value="">Choose Location</option>
                            <?php foreach($locations as $location){ ?>
                                <option value="<?php echo $location['location_id']?>"><?php echo $location['location_name']?></option>
                                <?php  }?>
                        </select>
                    </div>
                    <div class="form-group mt-15">
                        <input type="text" name="first_name" id="first_name" class="form-control p-5 bg-secondary" placeholder="" required>
                        <label for="first_name" class="form-label p-5">Enter First Name</label>
                    </div>
                    <div class="form-group mt-25">
                        <input type="text" name="last_name" id="last_name" class="form-control p-5 bg-secondary" placeholder="" required>
                        <label for="last_name" class="form-label p-5">Enter Last Name</label>
                    </div>
                    <div class="form-group mt-25">
                        <input type="phone" name="phone" id="phone" class="form-control p-5 bg-secondary" placeholder="" required>
                        <label for="number" class="form-label p-5">Enter Phone Number</label>
                    </div>
                    <div class="form-group mt-25">
                        <input type="email" name="email" id="email" class="form-control p-5 bg-secondary" placeholder="" required>
                        <label for="email" class="form-label p-5">Enter Email</label>
                    </div>
                    <div class="form-group mt-25">
                        <input type="password" name="password" id="password" class="form-control p-5 bg-secondary" placeholder="" required>
                        <label for="password" class="form-label p-5">Enter Password</label>
                    </div>
                    <div class="form-group mt-25">
                        <input type="state" name="state" id="state" class="form-control p-5 bg-secondary" placeholder="" required> 
                        <label for="text" class="form-label p-5">Enter State</label>
                    </div>
                    <div class="form-group mt-25">
                        <input type="city" name="city" id="city" class="form-control p-5 bg-secondary" placeholder="" required>
                        <label for="text" class="form-label p-5">Enter City</label>
                    </div>
                    <div class="form-group mt-25">
                        <input type="zipcode" min="1" name="zipcode" id="zipcode" class="form-control p-5 bg-secondary" placeholder="" required>
                        <label for="number" class="form-label p-5">Enter Zipcode</label>
                    </div>
                    <div class="form-group mt-25">
                        <textarea name="address" id="address" class="form-control p-5 bg-secondary" placeholder="" required></textarea>
                        <label for="text" class="form-label p-5">Enter Address</label>
                    </div>
                    <input type="submit" value="Register" class="btn bg-primary text-white p-5 mt-5 ">
            </form>
        </div>
    </div>
    
</div>


