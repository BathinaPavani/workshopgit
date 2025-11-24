<?php 
include("head.php");
include("../dbConn.php");

$user_id = $_GET['user_id'];

// Fetch user details from DB
$sql = "SELECT * FROM users WHERE user_id = $user_id";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    echo "User not found!";
    exit();
}

$user = $result->fetch_assoc();
?>


<div class="row">
    <div class="w-30"></div>
    <div class="w-35">
        <div class="card mt-30 p-15 bg-secondary">
            <form action="../intermediary/editUserAction.php" method="post">
                <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
                <div class="text-center text-secondary h5">Edit  User</div>

                <div class="form-group mt-15">
                    <input type="text" name="first_name" id="first_name" class="form-control p-5 bg-secondary" placeholder="" value="<?php echo htmlspecialchars($user['first_name']); ?>" required>
                    <label for="first_name" class="form-label p-5">Enter First Name</label>
                </div>

                <div class="form-group mt-25">
                    <input type="text" name="last_name" id="last_name" class="form-control p-5 bg-secondary" placeholder="" value="<?php echo htmlspecialchars($user['last_name']); ?>" required>
                    <label for="last_name" class="form-label p-5">Enter Last Name</label>
                </div>

                <div class="form-group mt-25">
                    <input type="phone" name="phone" id="phone" class="form-control p-5 bg-secondary" placeholder="" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                    <label for="number" class="form-label p-5">Enter Phone Number</label>
                </div>

                <div class="form-group mt-25">
                    <input type="email" name="email" id="email" class="form-control p-5 bg-secondary" placeholder="" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                    <label for="email" class="form-label p-5">Enter Email</label>
                </div>

                <div class="form-group mt-25">
                    <input type="password" name="password" id="password" class="form-control p-5 bg-secondary" placeholder="">
                    <label for="password" class="form-label p-5">Password (leave blank to keep current)</label>
                </div>


                <div class="form-group mt-25">
                    <input type="state" name="state" id="state" class="form-control p-5 bg-secondary" placeholder="" value="<?php echo htmlspecialchars($user['state']); ?>" required> 
                    <label for="text" class="form-label p-5">Enter State</label>
                </div>

                <div class="form-group mt-25">
                    <input type="city" name="city" id="city" class="form-control p-5 bg-secondary" placeholder="" value="<?php echo htmlspecialchars($user['city']); ?>" required>
                    <label for="text" class="form-label p-5">Enter City</label>
                </div>

                <div class="form-group mt-25">
                    <input type="zipcode" name="zipcode" id="zipcode" class="form-control p-5 bg-secondary" placeholder="" value="<?php echo htmlspecialchars($user['zipcode']); ?>" required>
                    <label for="number" class="form-label p-5">Enter Zipcode</label>
                </div>

                <div class="form-group mt-25">
                    <textarea name="address" id="address" class="form-control p-5 bg-secondary" placeholder="" required><?php echo htmlspecialchars($user['address']); ?></textarea>
                    <label for="text" class="form-label p-5">Enter Address</label>
                </div>

                <input type="submit" value="Update" class="btn bg-primary text-white p-5 mt-5 ">
            </form>
        </div>
    </div>
</div>
