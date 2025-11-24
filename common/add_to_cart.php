
<?php include "head.php"; ?> <!-- Include header file (contains HTML head, CSS, scripts, etc.) -->
<?php include "../dbConn.php"; ?> <!-- Include database connection -->
<?php include "../intermediary/add_to_cart_action.php";?> <!-- Include the action file that processes "Add to Cart" form -->

<?php
// Get product_availability_id and manager_id from the URL (via GET method)
$product_availability_id = $_GET['product_availability_id'];
$manager_id = $_GET['manager_id'];
?>

<div class="row"> <!-- Start of main row layout -->
    <div class="w-30"></div> <!-- Empty space column for alignment -->

    <div class="w-20"> <!-- Center column where the card is placed -->
        <div class="card mt-100 P-15 bg-secondary"> <!-- Card container with margin-top and padding -->
            
            <!-- Title -->
            <div class="text-center text-secondary mt-20 h5">Add To Cart</div>

            <!-- Add to Cart form -->
            <!-- Form will POST data to "add_to_cart_action.php" for processing -->
            <!-- enctype="multipart/form-data" is included in case file upload is needed, 
                 but here it's not strictly necessary since only numeric values are submitted -->
            <form action="../intermediary/add_to_cart_action.php" method="POST" enctype="multipart/form-data">
                
                <!-- Hidden field: Product Availability ID (passed from URL) -->
                <input type="hidden" name="product_availability_id" value="<?php echo $product_availability_id ?>" >
                
                <!-- Hidden field: Manager ID (passed from URL) -->
                <input type="hidden" name="manager_id" value="<?php echo $manager_id ?>" >

                <!-- Input: Quantity of product user wants to add to cart -->
                <div class="form-group mt-25">
                    <input type="number" name="quantity" id="quantity" 
                           class="form-control p-5 bg-secondary" 
                           placeholder="Enter Quantity" required>
                </div>

                <!-- Submit button -->
                <input type="submit" value="Add To Cart" 
                       class="btn bg-primary text-white p-10 mt-25">
            </form>
        </div>
    </div>

    <div class="w-30"></div> <!-- Extra spacing column for alignment -->
</div>
