<?php include "links.php"; ?>   <!-- Includes links.php file (CSS, JS, or common links) -->
<?php SESSION_start(); ?>       <!-- Starts a new session or resumes an existing one -->

<?php 
// Check if there is no user role set in the session
if(empty($_SESSION['role'])){?>

<!-- Navigation bar for guests (not logged in) -->
<nav class="nav bg-primary  w-100 mt-15">
    <div class="nav-item">
        <div class="logo p-10 text-secondary">Inventory Management System</div>
    </div>
    <div class="nav-item ">
        <div class="nav-menu">
            <!-- Menu links for guests -->
            <div class="nav-menu-item"><a href="../common/index.php" class="nav-link text-primary p-15">Home</a></div>
            <div class="nav-menu-item"><a href="../admin/admin_login.php"class="nav-link text-primary p-15">Admin</a></div>
            <div class="nav-menu-item"><a href="../manager/manager_login.php" class="nav-link text-primary p-15">Manager</a></div>
            <div class="nav-menu-item"><a href="../user/user_login.php" class="nav-link text-primary p-15">User</a></div>
        </div>
    </div>
</nav>

<!-- Background style for guest view -->
<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            background-image: url('https://thumbs.dreamstime.com/b/inventory-management-words-logistic-supply-chain-control-boxes-p-d-letters-surrounded-cardboard-full-products-48684150.jpg');
            background-size: cover;
            background-position: cover;
            background-repeat: no-repeat;
            margin: 0;
            padding: 0;
        }
    </style>
</head>
<body>
</body>
</html>

<?php }elseif($_SESSION['role']=='admin'){?>  

<!-- Navigation bar for Admin role -->
<nav class="nav bg-primary  w-100 mt-15 p-15">
    <div class="nav-item">
    </diadd_product.phpv> <!-- (typo, looks like extra text) -->
    <div class="nav-item ">
        <div class="nav-menu">
            <!-- Menu links for Admin -->
            <div class="nav-menu-item"><a href="../admin/admin_home.php" class="nav-link text-primary p-15">Admin Home</a></div>
            <div class="nav-menu-item"><a href="../common/view_manager.php"class="nav-link text-primary p-15">View Manager</a></div>
            <div class="nav-menu-item"><a href="../common/add_location.php"class="nav-link text-primary p-15">Locations</a></div>
            <div class="nav-menu-item"><a href="../common/add_category.php" class="nav-link text-primary p-15">Categories</a></div>
            <div class="nav-menu-item"><a href="../common/add_product.php" class="nav-link text-primary p-15">Products</a></div>
            <div class="nav-menu-item"><a href="../common/view_products.php?category_id=&product_id=" class="nav-link text-primary p-15">View Products</a></div>
            <div class="nav-menu-item"><a href="../common/view_cart.php?view_type=Ordered" class="nav-link text-primary p-15">Orders</a></div>
            <div class="nav-menu-item"><a href="../common/view_cart.php?view_type=Dispatched" class="nav-link text-primary p-15">Dispatched</a></div>
            <div class="nav-menu-item"><a href="../common/view_cart.php?view_type=History" class="nav-link text-primary p-15">History</a></div>
            <div class="nav-menu-item"><a href="../common/logout.php" class="nav-link text-primary p-15">Logout</a></div>
        </div>
    </div>
</nav>

<!-- Background style for Admin view -->
<style>
    body {
        background-image: url('https://cdn.shopify.com/s/files/1/1246/6441/articles/Inventory_Specialist.png?v=1727354902');
        background-size: cover;
        background-position: cover;
        background-repeat: no-repeat;
        margin: 0;
        padding: 0;
    }
</style>

<?php }elseif($_SESSION['role']=='manager'){?>  

<!-- Navigation bar for Manager role -->
<nav class="nav bg-primary  w-100 mt-15">
    <div class="nav-item">
        <div class="logo p-10 text-secondary">Inventory Management System</div>
    </div>
    <div class="nav-item ">
        <div class="nav-menu">
            <!-- Menu links for Manager -->
            <div class="nav-menu-item"><a href="../manager/manager_home.php" class="nav-link text-primary p-15">Home</a></div>
            <div class="nav-menu-item"><a href="../common/add_product.php" class="nav-link text-primary p-15">Products</a></div>
            <div class="nav-menu-item"><a href="../common/view_products.php?category_id=&product_id=" class="nav-link text-primary p-15">View Products</a></div>
            <div class="nav-menu-item"><a href="../common/view_cart.php?view_type=Ordered" class="nav-link text-primary p-15">Orders</a></div>
            <div class="nav-menu-item"><a href="../common/view_cart.php?view_type=Dispatched" class="nav-link text-primary p-15">Dispatched</a></div>
            <div class="nav-menu-item"><a href="../common/view_cart.php?view_type=History" class="nav-link text-primary p-15">History</a></div>
            <div class="nav-menu-item"><a href="../common/logout.php" class="nav-link text-primary p-15">Logout</a></div>
        </div>
    </div>
</nav>

<!-- Background style for Manager view -->
<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            background-image: url('https://cdn.shopify.com/s/files/1/1246/6441/articles/Shopify_Retail_BlogHeader_Inventory_Control_FA.jpg?v=1727355103');
            background-size: cover;
            background-position: cover;
            background-repeat: no-repeat;
            margin: 0;
            padding: 0;
        }
    </style>
</head>
<body>
</body>
</html>

<?php }elseif($_SESSION['role']=='user'){?>  

<!-- Navigation bar for User role -->
<nav class="nav bg-primary  w-100 mt-15">
    <div class="nav-item">
        <div class="logo p-10 text-secondary">Inventory Management System</div>
    </div>
    <div class="nav-item ">
        <div class="nav-menu">
            <!-- Menu links for User -->
            <div class="nav-menu-item"><a href="../user/user_home.php" class="nav-link text-primary p-15">User Home</a></div>
            <div class="nav-menu-item"><a href="../common/view_products.php?category_id=&product_id=" class="nav-link text-primary p-15">View Products</a></div>
            <div class="nav-menu-item"><a href="../common/view_cart.php?view_type=Cart" class="nav-link text-primary p-15">View Cart</a></div>
            <div class="nav-menu-item"><a href="../common/view_cart.php?view_type=Ordered" class="nav-link text-primary p-15">Orders</a></div>
            <div class="nav-menu-item"><a href="../common/view_cart.php?view_type=History" class="nav-link text-primary p-15">History</a></div>
            <div class="nav-menu-item"><a href="../common/logout.php" class="nav-link text-primary p-15">Logout</a></div>
        </div>
    </div>
</nav>

<!-- Background style for User view -->
<style>
        body {
            background-image: url('https://static.vecteezy.com/system/resources/thumbnails/002/310/477/small/checking-inventory-qc-quality-control-to-assure-product-delivery-concept-smart-businessman-entrepreneur-starting-online-business-checking-package-before-shipping-vector.jpg');
            background-size: cover;
            background-position: cover;
            background-repeat: no-repeat;
            margin: 0;
            padding: 0;
        }
    </style>
<?php }  ?>

