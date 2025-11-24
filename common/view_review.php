<?php include "head.php"; ?>
<?php include "../dbConn.php"; ?>

<?php 
 $sql = "select * from reviews";
 $reviews = $conn->query($sql);
?>


<div class="text-center h4 text-secondary  mt-40">View Ratings</div>
<div class="p-15">
<table id="mytable" class="table text-secondary w-100">
   <thead>     
    <tr>
    <th>User</th>
    <th>Rating</th>
    <th>Review</th>
  </tr>
</thead>
<tbody>
    <?php foreach($reviews as $review){
        $sql2 = "select * from users where user_id = '".$review['user_id']."'";
        $users = $conn->query($sql2); ?>
        <tr>
            <td>
            <?php foreach($users as $user){ ?>
                    <?php echo $user['first_name']?> <?php echo $user['last_name']?>
            <?php }?>
            </td>
            <td><?php echo $review['rating']?></td>
            <td><?php echo $review['review']?></td>
        <tr>
    <?php  }?>
</tbody>
</table>
</div>