<?php include "head.php"; ?>   <!-- Include header file (HTML head, styles, etc.) -->
<?php include "../dbConn.php"; ?> <!-- Include database connection file -->
<?php include "../intermediary/add_location_action.php";?> <!-- Include file that processes add location form -->

<div class="row">
    <div class="w-10"></div> <!-- Empty column for spacing -->

    <!-- Left section: Add Location form -->
    <div class="w-40">
        <div class="card mt-100 bg-secondary">
            <div class="row">
                <div class="w-100 p-5">
                    <!-- Title -->
                    <div class="text-center text-secondary mt-5 h5">Add Location</div>

                    <!-- Form to add new location -->
                    <form action="../intermediary/add_location_action.php" method="POST">
                        
                        <!-- Input for Location Name -->
                        <div class="form-group mt-25">
                            <input type="text" name="location_name" id="location_name" 
                                   class="form-control p-5 bg-secondary" placeholder="" required>
                            <label for="location_name" class="form-label p-5">Enter Location Name</label>
                        </div>

                        <!-- Input for Zipcode -->
                        <div class="form-group mt-25">
                            <input type="number" min="1" name="zipcode" id="zipcode" 
                                   class="form-control p-5 bg-secondary" placeholder="" required>
                            <label for="zipcode" class="form-label p-5">Enter Zipcode</label>
                        </div>

                        <!-- Submit button -->
                        <input type="submit" value="Add Location" 
                               class="btn bg-primary text-white p-10 mt-15">
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Right section: View Locations table -->
    <div class="w-40 mt-35 p-10">
        <?php 
        // Query to get all locations from the database
        $sql = "select * from locations";
        $locations = $conn->query($sql); // Execute query, store results in $locations
        ?>

        <!-- Title -->
        <div class="text-center h4 text-secondary mt-40">View Locations</div>
        <div class="p-15">

            <!-- Table to display locations -->
            <table id="mytable" class="table text-secondary w-100">
                <thead>     
                    <tr>
                        <th>Location Name</th>
                        <th>Zipcode</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Loop through each row in $locations and display -->
                    <?php foreach($locations as $location){ ?>   
                        <tr>
                            <td><?php echo $location['location_name']?></td> <!-- Display location name -->
                            <td><?php echo $location['zipcode']?></td>       <!-- Display zipcode -->
                        <tr>
                    <?php  }?>
                </tbody>
            </table>
        </div>
    </div>
</div>
