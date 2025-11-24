<?php include "head.php"; ?>
<?php include "../dbConn.php"; ?>
<?php
    $category_id = isset($_GET['category_id']) ? $_GET['category_id'] : "";
    $product_id = isset($_GET['product_id']) ?   $_GET['product_id'] : "";

    // Get categories
    $sql2 = "SELECT * FROM categories";
    $categories = $conn->query($sql2);

    // Get products (filtered if category chosen)
    if($category_id != "" && $product_id == ""){
        $sql = "SELECT * FROM products WHERE category_id = '".$category_id."'";
    } elseif($category_id == "" && $product_id != ""){
        $sql = "SELECT * FROM products WHERE product_id = '".$product_id."'";
    } elseif($category_id != "" && $product_id != ""){
        $sql = "SELECT * FROM products WHERE category_id = '".$category_id."' AND product_id = '".$product_id."'";
    } else {
        $sql = "SELECT * FROM products";
    }

    $products = $conn->query($sql);
?>

<div class="text-center h4 text-secondary mt-40">View Products</div>
<div class="w-80 m-auto">
    <form action="view_products.php" method="get">
        <div class="row">
            <!-- Category Dropdown -->
            <div class="w-30">
                <div class="form-group p-5 mt-25">
                    <select name="category_id" id="category_id" class="form-control p-5 bg-secondary" onchange="this.form.submit()">
                        <option value="">Choose Category</option>
                        <?php foreach($categories as $category){ ?>
                            <option value="<?php echo $category['category_id']?>"
                                <?php if($category_id == $category['category_id']) echo "selected"; ?>>
                                <?php echo $category['category_name']?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
            </div>

            <!-- Product Dropdown (depends on category) -->
            <div class="w-30">
                <div class="form-group p-5 mt-25">
                    <select name="product_id" id="product_id" class="form-control p-5 bg-secondary">
                        <option value="">Choose Product</option>
                        <?php 
                        // load only products in selected category (or all if no category chosen)
                        $prodSql = $category_id != "" ? 
                                   "SELECT * FROM products WHERE category_id='".$category_id."'" : 
                                   "SELECT * FROM products";
                        $prodList = $conn->query($prodSql);
                        foreach($prodList as $prod){ ?>
                            <option value="<?php echo $prod['product_id']?>"
                                <?php if($product_id == $prod['product_id']) echo "selected"; ?>>
                                <?php echo $prod['product_name']?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
            </div>

            <div class="w-30">
                <input type="submit" value="Search" class="btn bg-primary text-white p-10 mt-20">
            </div>
        </div>
    </form>
</div>

<!-- Product Cards -->
<div class="row">
    <?php foreach($products as $product){ 
        $catRes = $conn->query("SELECT * FROM categories WHERE category_id= '".$product['category_id']."'");
        $category = $catRes->fetch_assoc();
    ?>
        <div class="w-20 p-10"> <!-- use fixed width per card -->
            <div class="card mt-20 p-10 bg-secondary">
                <div class="text-center h5 text-secondary mt-5">
                    <?php echo $product['product_name'] ?>
                </div>
                <div class="text-center mt-5">
                    <img src="../static/<?php echo $product['image']?>" 
                         class="img img-bordered" 
                         style="width:250px; height:150px;">
                </div>

                <?php if($_SESSION['role']!='user'){?>
                    <div class="h6">Price: $<?php echo $product['price'] ?></div>
                <?php } ?>

                <div class="h6"><?php echo $category['category_name']?> Category</div>

                <?php if($_SESSION['role']=='admin'){?>
                    <a href="view_availability.php?product_id=<?php echo $product['product_id'] ?>" 
                       class="btn bg-primary text-white p-10 mt-5">View Availability</a>
                <?php } ?>

                <?php if($_SESSION['role']=='manager'){?>
                    <a href="update_quantity.php?product_id=<?php echo $product['product_id'] ?>&price=<?php echo $product['price'] ?>" 
                       class="btn bg-primary text-white p-10 mt-5">Update Quantity</a>
                <?php } ?>

                <?php if($_SESSION['role']=='user'){?>
                    <a href="view_availability.php?product_id=<?php echo $product['product_id'] ?>" 
                       class="btn bg-primary text-white p-10 mt-5">Add To Cart</a>
                <?php } ?>

                <div><?php echo $product['description'] ?></div>
            </div>
        </div>
    <?php } ?>
</div>
