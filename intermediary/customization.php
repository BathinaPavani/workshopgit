<!--<?php include "../dbConn.php"; ?>


 <?php                       
$order_id = $_GET['order_id'];
$sql = "select * from order_items where order_id='".$order_id."'";
$order_items = $conn->query($sql);

?>

<div class="row">
    <?php foreach($order_items as $order_item){
         ?>
    
        <div class="w-30"></div>
        <div class="w-35">
            <div class="card mt-100 p-10 bg-secondary text-center">
                <div>
                    <img src="static/<?php echo $order_item['image_to_print']?>" class="img img-bordered" style="width:250px; height:150px;">
                </div>
                <div>Quantity :  <b><?php echo  $order_item['quantity']?></b></div>
                <div class=" mt-5">Color : <b><?php echo  $order_item['color']?></b></div>
                <div class= "mt-5">Text To print : <b><?php echo  $order_item['text_to_print']?></b></div>
                <div class=" mt-5 Text Center">Description:</b></div>
                <div class=" mt-5"><b><?php echo  $order_item['description']?></b></div>



        </div>

    <?php }?>
</div>-->