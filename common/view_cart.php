<?php include "head.php"; ?>
<?php include "../dbConn.php"; ?>
<?php 
$view_type = $_GET['view_type'];
$sql=null;
if($_SESSION['role']=='user'){
$user_id = $_SESSION['user_id'];
    if($view_type=='Cart'){
        $sql = " select * from orders where user_id = '".$user_id."' and  status='Cart' ";                                                                                                           
    }else if($view_type=='Ordered'){
        $sql = " select * from orders where user_id = '".$user_id."' and  (status='Ordered' or status='Dispatched') ";
    }else if($view_type=='History'){
        $sql = " select * from orders where user_id = '".$user_id."' and  (status='Order Cancelled' or status='Delivered' or status='Reviewed') ";
    }
}else if($_SESSION['role']=='manager'){
$manager_id = $_SESSION['manager_id'];
    if($view_type=='Ordered'){
        $sql = " select * from orders where manager_id = '".$manager_id."' and  status='Ordered' ";                                                                                                           
    }else if($view_type=='Dispatched'){
        $sql = " select * from orders where manager_id = '".$manager_id."' and  status='Dispatched' ";
    }else if($view_type=='History'){
        $sql = " select * from orders where manager_id = '".$manager_id."' and  (status='Order Cancelled' or status='Delivered' or status='Reviewed') ";
    }
}else if($_SESSION['role']=='admin'){
    if($view_type=='Ordered'){
        $sql = " select * from orders where status='Ordered' ";                                                                                                           
    }else if($view_type=='Dispatched'){
        $sql = " select * from orders where status='Dispatched' ";
    }else if($view_type=='History'){
        $sql = " select * from orders where (status='Order Cancelled' or status='Delivered' or status='Reviewed') ";
    }
}
$orders = $conn->query($sql);
if($orders ->num_rows > 0){
    foreach($orders as $order){
        $sql = "select * from managers  where manager_id= '".$order['manager_id']."'";
        $managers = $conn->query($sql);
        $sql = "select * from users  where user_id= '".$order['user_id']."'";
        $users = $conn->query($sql);
        $sql = "select * from order_items where order_id = '".$order['order_id']."'";
        $order_items = $conn->query($sql);
        $sql = "select * from payments where order_id = '".$order['order_id']."'";
        $payments = $conn->query($sql);
        ?>
        <div class="row p-25">
            <div class="w-100">
                <div class="card mt-50 p-15 bg-secondary">
                    <div class="card-header">
                        <div class="row">
                            <div class="w-20">
                                <div class="w-100 h6">Manager</div>
                                <div class="">
                                <?php foreach($managers as $manager){ ?>
                                    <div class="mt-5">
                                        <?php echo $manager['first_name']?> <?php echo $manager['last_name']?>
                                    </div>
                                <?php }?> 
                                </div>
                            </div>
                            <div class="w-20">
                                <div class="h6">User</div>
                                <div class="">
                                    <?php foreach($users as $user){ ?>
                                        <div class="mt-5">
                                            <?php echo $user['first_name']?> <?php echo $user['last_name']?>
                                        </div>
                                    <?php }?> 
                                </div>
                            </div>
                            <div class="w-20">
                                <div class="h6">Date</div>
                                <div class="mt-5">
                                <?php echo $order['date']?></div>
                                </div>
                            <div class="w-20">
                                <div class="h6">Status</div>
                                <div class="mt-5">
                                <?php echo $order['status']?></div>
                            </div>
                            <div class="w-20">
                                <?php if($order['status']!='Cart'){
                                        foreach($payments as $payment){?>
                                    <div class="mt-10">
                                        <a href="view_payments.php?order_id=<?php echo $order['order_id'] ?>&payment_id=<?php echo $payment['payment_id'] ?>" class="btn bg-success p-5 text-white ">View Payments</a>
                                    </div>
                                <?php } }?>
                            </div>
                            <!-- <div class="w-10">
                                <?php if($order['status']=='Reviewed'){?>
                                    <div class=" h6">Reviews</div>
                                    <div class="mt-5">
                                        <a href="view_review.php?user_id=<?php echo $user['user_id'] ?>&order_id=<?php echo $order['order_id'] ?>" class="btn bg-success p-5 text-white  mt-5">View Reviews</a>
                                    </div>
                                <?php } ?>
                            </div> -->
                        </div>
                    </div>
                    <div class="card-body mt-5">
                        <div class="row">
                            <?php
                            $total_price = 0;
                                foreach($order_items as $order_item){
                                    $sql = "select * from product_availability where product_availability_id = '".$order_item['product_availability_id']."'";
                                    $product_availability = $conn->query($sql);
                                ?>
                                <div class="w-18 p-15">
                                    <div class="card mt-10 p-15 bg-secondary">
                                        <?php foreach($product_availability as $product_availabile){
                                            $sql = "select * from products where product_id =  '".$product_availabile['product_id']."'";
                                            $products = $conn->query($sql);
                                                foreach($products as $product){
                                                    $total_price = $total_price+$product_availabile['price']*$order_item['quantity'];
                                                    ?>
                                                <div class="text-center h5 text-secondary  mt-5"><?php echo $product['product_name'] ?></div>
                                                <div class="" >
                                                    <img src="../static/<?php echo $product['image']?>" class="img img-bordered" style="width:250px; height:150px;">
                                                </div>
                                                <div class="">
                                                    <div class="" style="font-size:14px">Quantity : <?php echo $order_item['quantity'] ?></div>
                                                </div>
                                                <div class="">
                                                    <div class="" style="font-size:14px">Price : $<?php echo $product_availabile['price'] ?></div>
                                                </div>
                                                <div class="">
                                                    <div class="" style="font-size:14px">Total price : $<?php echo $product_availabile['price']*$order_item['quantity'] ?></div>
                                                </div>
                                                <?php if($_SESSION['role']=='user'){
                                                    if($order['status']=='Cart'){
                                                    ?>
                                                    <a href="../intermediary/remove.php?order_item_id=<?php echo $order_item['order_item_id'] ?>&order_id=<?php echo $order_item['order_id'] ?>" class="btn bg-danger p-5  text-white mt-5">Remove</a>
                                                <?php } } ?>

                                        <?php } }?> 
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="row p-10 mt-5">
                            <div class="w-20">
                                <div class="h5" >Total price : $<?php echo $total_price ?></div>
                            </div>
                            <div class="w-20">
                                <?php if($_SESSION['role']=='user'){
                                    if($order['status']=='Cart'){
                                    ?>
                                    <form action="order_now.php" method="post">
                                        <input type="hidden" name="order_id" value="<?php echo $order['order_id'] ?>">
                                        <input type="hidden" name="total_price" value="<?php echo $total_price ?>">
                                        <input type="submit" value="Order Now" class="btn bg-primary p-10  text-white">
                                    </form>
                                <?php }  ?>
                                <?php
                                    if($order['status']=='Ordered'){
                                        foreach($payments as $payment){?>
                                    <form action="../intermediary/cancel_order.php" method="post">
                                        <input type="hidden" name="order_id" value="<?php echo $order['order_id'] ?>">
                                        <input type="hidden" name="payment_id" value="<?php echo $payment['payment_id'] ?>">
                                        <input type="submit" value="Cancel Order" class="btn bg-danger p-10  text-white">
                                    </form>
                                <?php }} ?>
                                <?php
                                    if($order['status']=='Dispatched'){?>
                                    <form action="../intermediary/delivered.php" method="post">
                                        <input type="hidden" name="order_id" value="<?php echo $order['order_id'] ?>">
                                        <input type="submit" value="mark as received" class="btn bg-success p-10  text-white">
                                    </form>
                                <?php } ?>
                                <?php
                                    if($order['status']=='Delivered'){
                                        foreach($users as $user){
                                        ?>
                                    <form action="reviews.php" method="post">
                                        <input type="hidden" name="order_id" value="<?php echo $order['order_id'] ?>">
                                        <input type="hidden" name="user_id" value="<?php echo $user['user_id'] ?>">
                                        <input type="submit" value="Give Review&Rating" class="btn bg-success p-10  text-white">
                                    </form>
                                <?php }}} ?>
                            </div>
                            <div class="w-20">
                                <?php if($_SESSION['role']!='user'){
                                    if($order['status']=='Ordered'){
                                    ?>
                                    <form action="../intermediary/dispatched.php" method="post">
                                        <input type="hidden" name="order_id" value="<?php echo $order['order_id'] ?>">
                                        <input type="submit" value="Dispatched" class="btn bg-success p-10  text-white">
                                    </form>
                                <?php } } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="w-20"></div>
            </div>
        </div>
    <?php }?>
  <?php 
}else{
    $url = "msg.php?msg=There is No Orders&color=text-danger";
    header("Location:".$url);
}

?>