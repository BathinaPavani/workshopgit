<?php include("../dbConn.php") ?>
<?php SESSION_start(); ?>
<?php

$product_id = $_POST['product_id'];
$quantity = $_POST['quantity'];
$manager_id = $_SESSION['manager_id'];

$price = $_POST['price'];

$sql = "select * from product_availability where manager_id='".$manager_id."' and product_id='".$product_id."' ";

$product_availability = $conn->query($sql);

if($product_availability ->num_rows > 0){
    $sql1 = "update  product_availability set quantity = quantity+'".$quantity."', price = '".$price."' where manager_id='".$manager_id."' and product_id='".$product_id."' ";
    if($conn->query($sql1)==TRUE){
        $url =  "../common/msg.php?msg= Quantity Updated Successfully&color=text-success";
        $conn->commit();
        header("Location:".$url);
    }else{
        $url = "../common/msg.php?msg=Something Went Wrong ".$conn->error."&color=text-danger";
        header("Location:".$url);
    }
}else{
    $sql2 = "insert into product_availability(quantity,product_id,manager_id,price) values('".$quantity."', '".$product_id."', '".$_SESSION['manager_id']."','".$price."')"; 
    echo $sql2;
    if($conn->query($sql2)==TRUE){
        $url =  "../common/msg.php?msg= Quantity Updated Successfully&color=text-success";
        $conn->commit();
        header("Location:".$url);
    }else{
        $url = "../common/msg.php?msg=Something Went Wrong ".$conn->error."&color=text-danger";
        header("Location:".$url);
    }
}
?>