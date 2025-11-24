<?php 
include("head.php");
include("../dbConn.php");

$manager_id = $_GET['manager_id'];

// Fetch user details from DB
$sql = "SELECT * FROM managers WHERE manager_id = $manager_id";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    echo "Manager not found!";
    exit();
}

$user = $result->fetch_assoc();
?>


<div class="row">
    <div class="w-30"></div>
    <div class="w-35">
        <div class="card mt-30 p-15 bg-secondary">
            <form action="../intermediary/editManagerAction.php" method="post">
                <input type="hidden" name="manager_id" value="<?php echo $user['manager_id']; ?>">
                <div class="text-center text-secondary h5">Edit  Manager</div>

                <div class="form-group mt-15">
                    <input type="text" name="first_name" id="first_name" class="form-control p-5 bg-secondary" placeholder="" value="<?php echo htmlspecialchars($user['first_name']); ?>" required>
                    <label for="first_name" class="form-label p-5">Enter First Name</label>
                </div>

                <div class="form-group mt-25">
                    <input type="text" name="last_name" id="last_name" class="form-control p-5 bg-secondary" placeholder="" value="<?php echo htmlspecialchars($user['last_name']); ?>" required>
                    <label for="last_name" class="form-label p-5">Enter Last Name</label>
                </div>

              

                <div class="form-group mt-25">
                    <input type="password" name="password" id="password" class="form-control p-5 bg-secondary" placeholder="">
                    <label for="password" class="form-label p-5">Password (leave blank to keep current)</label>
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
