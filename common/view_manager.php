<?php include "head.php"; ?>
<?php include "../dbConn.php"; ?>
<?php 
    $sql = "select * from managers";
    $managers = $conn->query($sql);
?>
<div class="text-center h4 text-secondary  mt-40">View Managers</div>
<div class="p-15">
<table id="mytable" class="table text-secondary w-100">
   <thead>     
    <tr>
    <th>Manager Id</th>
    <th>First Name</th>
    <th>Last Name</th>
    <th>Email</th>
    <th>Phone Number</th>
    <th>State</th>
    <th>City</th>
    <th>Zipcode</th>
    <th>Address</th>
    <th>Status</th>
    <th>Action</th>
  </tr>
</thead>
<tbody>
    <?php foreach($managers as $manager){ ?>
        <tr>
            <td><?php echo $manager['manager_id']?></td>
            <td><?php echo $manager['first_name']?></td>
            <td><?php echo $manager['last_name']?></td>
            <td><?php echo $manager['email']?></td>
            <td><?php echo $manager['phone']?></td>
            <td><?php echo $manager['state']?></td>
            <td><?php echo $manager['city']?></td>
            <td><?php echo $manager['zipcode']?></td>
            <td><?php echo $manager['address']?></td>
            <td><?php echo $manager['status'] ?></td>
            <td>
                <?php 
                if($manager['status']=='UnAuthorized'){?>
                <a href="../intermediary/deactivate_manager.php?manager_id=<?php echo $manager['manager_id']?>" class="btn bg-primary text-white p-5">Activate</a>
                <?php }else{?>
                <a href="../intermediary/deactivate_manager.php?manager_id=<?php echo $manager['manager_id']?>" class="btn bg-danger text-white p-5">Deactivate</a>
                <?php }?>
            </td>
        <tr>
    <?php  }?>
</tbody>
</table>
</div>