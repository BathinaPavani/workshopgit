<?php include("../common/head.php") ?>
<?php include("../dbConn.php") ?>

<?php include("../QueryResult/Registrations.php") ?>





<?php 
$product_name = $_POST['product_name'];
$price = $_POST['price'];
$description = $_POST['description'];
$category_id = $_POST['category_id'];
$target_path = $target_path.basename($_FILES['image']['name']);   
    echo $target_path;
    if(move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {  
        echo "File uploaded successfully!";  
    } else{  
        echo "Sorry, file not uploaded, please try again!";  
    }  
$image = $_FILES["image"]["name"];
$registration = new Registrations();
$msg = $registration->add_product($product_name, $price, $image, $description, $category_id);
$url =  "../common/add_product.php";
header("Location:".$url);
?>