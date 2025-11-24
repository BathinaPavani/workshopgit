<?php include "head.php"; ?>   <!-- Include header file (HTML head, CSS, etc.) -->
<?php include "../dbConn.php"; ?> <!-- Include database connection file -->
<?php include "../intermediary/add_category_action.php";?> <!-- Include the PHP file that processes adding category -->

<script>
    // JavaScript function to validate category form before submission
    function validateCategoryForm() {
        let categoryName = document.getElementById("category_name").value.trim(); // Get value from input box and remove extra spaces
        let capitalLetterPattern = /^[A-Z]/; // Regex: checks if the first letter is capital A-Z

        if (categoryName === "") { // Check if input is empty
            alert("Category name is required!");
            return false; // Stop form submission
        }

        if (!capitalLetterPattern.test(categoryName)) { // Check if first letter is NOT capital
            alert("Category name must start with a capital letter!");
            return false; // Stop form submission
        }

        return true; // If all checks pass, allow form submission
    }

    // Attach validation function to form submission
    document.querySelector("form").onsubmit = validateCategoryForm;
</script>

<div class="row">
    <div class="w-10"></div>
    <div class="w-40">
        <div class="card mt-100  bg-secondary">
            <div class="row">
                <div class="w-100 p-10">
                    <!-- Page title -->
                    <div class="text-center text-secondary mt-20  h5">Add Category</div>

                    <!-- Form for adding category -->
                    <form action="../intermediary/add_category_action.php" method="POST">
                        <div class="form-group  mt-25">
                            <!-- Input field for category name -->
                            <input type="text" name="category_name" id="category_name" 
                                   class="form-control p-5 bg-secondary" placeholder="" required>
                            <label for="category_name" class="form-label p-5">Enter Category Name</label>
                        </div>
                        <!-- Submit button -->
                        <input type="submit" value="Add Category" class="btn bg-primary text-white p-10 mt-25">
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Section to display categories -->
    <div class="w-40 mt-35 p-10">
        <?php 
        // Fetch all categories from database
        $sql = "select * from categories";
        $categories = $conn->query($sql);
        ?>

        <!-- Title -->
        <div class="text-center h4 text-secondary  mt-40">View Categories</div>
        <div class="p-15">
            <!-- Table to display categories -->
            <table id="mytable" class="table text-secondary w-100">
                <thead>     
                    <tr>
                        <th>Category Name</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Loop through categories and display each one in a row -->
                    <?php foreach($categories as $category){ ?>
                        <tr>
                            <td><?php echo $category['category_name']?></td>
                        <tr>
                    <?php  }?>
                </tbody>
            </table>
        </div>
    </div>
</div>
