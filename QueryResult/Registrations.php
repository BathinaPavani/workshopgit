
<?php
class Registrations{
  function user_registration($first_name, $last_name, $phone, $email, $password, $state, $city, $zipcode, $address) {
    $sql = "select * from users where email='".$email."' or phone='".$phone."' ";
    include("../dbConn.php");
    $users = $conn->query($sql);
    if($users->num_rows>0){
      return "Already Exist";
      }else{
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
          $sql = "insert into users(first_name,last_name,phone,email,password,state,city,zipcode,address)
          values('".$first_name."','".$last_name."', '".$phone."', '".$email."', '".$hashedPassword."','".$state."','".$city."','".$zipcode."','".$address."')"; 
          if($conn->query($sql)==TRUE){
          return "User Registered Successfully";
          }else{
              return "Something Went Wrong ".$conn->error." &color=text-danger";
          }
      }
  }
  function manager_registration($first_name, $last_name, $phone, $email, $password, $state, $city, $zipcode, $address, $location_id) {
    $sql = "select * from managers where email='".$email."' or phone='".$phone."' ";
    include("../dbConn.php");
    $managers = $conn->query($sql);
    if($managers->num_rows>0){
      return "Already Exist";
      }else{
      $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "insert into managers(first_name,last_name,phone,email,password,state,city,zipcode,address,location_id)
        values('".$first_name."','".$last_name."', '".$phone."', '".$email."', '".$hashedPassword."','".$state."','".$city."','".$zipcode."','".$address."','".$location_id."')";
          if($conn->query($sql)==TRUE){
          return "Manager Registered Successfully";
          }else{
              return "Something Went Wrong ".$conn->error." &color=text-danger";
          }
      }
  }

  // ------------------- CATEGORY MANAGEMENT -------------------
  function add_category($category_name) {
    // Check if category already exists
    $sql = "select * from categories where category_name='".$category_name."' ";
    include("../dbConn.php");
    $categories = $conn->query($sql);

    if($categories->num_rows>0){
      return "Already Exist";
    }else{
      // Insert new category
      $sql = "insert into categories(category_name)
      values('".$category_name."')"; 
      if($conn->query($sql)==TRUE){
        return "add_category.php";
      }else{
        return "Something Went Wrong ".$conn->error." &color=text-danger";
      }
    }
  }

  // ------------------- LOCATION MANAGEMENT -------------------
  function add_location($location_name, $zipcode) {
    // Check if location already exists
    $sql = "select * from locations where location_name='".$location_name."' ";
    include("../dbConn.php");
    $locations = $conn->query($sql);

    if($locations->num_rows>0){
      return "Already Exist";
    }else{
      // Insert new location
      $sql = "insert into locations(location_name,zipcode)
      values('".$location_name."','".$zipcode."')"; 
      if($conn->query($sql)==TRUE){
        return "add_location.php";
      }else{
        return "Something Went Wrong ".$conn->error." &color=text-danger";
      }
    }
  }

  // ------------------- PRODUCT MANAGEMENT -------------------
  function add_product($product_name, $price, $image, $description, $category_id) {
    include("../dbConn.php");
    // Insert new product
    $sql = "insert into products(product_name,price,image,description,category_id)
    values('".$product_name."','".$price."','".$image."', '".$description."','".$category_id."')";  
    if($conn->query($sql)==TRUE){
      return "view_products.php";
    }else{
      return "Something Went Wrong ".$conn->error." &color=text-danger";
    }
  }

  function update_or_insert_product($product_id, $quantity, $price, $manager_id) {
    include("dbConn.php");

    // Check if product already available under this manager
    $sql = "select * from product_availability where manager_id='".$manager_id."' and product_id='".$product_id."'";
    $product_availability = $conn->query($sql);

    if($product_availability->num_rows > 0){
        // Update product quantity and price
        $sql1 = "update product_availability set quantity = quantity + '".$quantity."', price = '".$price."' 
                where manager_id='".$manager_id."' and product_id='".$product_id."'";
        if($conn->query($sql1) == TRUE){
            $conn->commit(); 
            return "Quantity Updated Successfully&color=text-success";
        }else{
            return "Something Went Wrong ".$conn->error."&color=text-danger";
        }
    } else {
        // Insert new availability record
        $sql2 = "insert into product_availability(quantity, product_id, manager_id, price) 
                values('".$quantity."', '".$product_id."', '".$manager_id."', '".$price."')";
        if($conn->query($sql2) == TRUE){
            $conn->commit();
            return "Quantity Added Successfully&color=text-success";
        }else{
            return "Something Went Wrong ".$conn->error."&color=text-danger";
        }
    }
  }

  // ------------------- CART MANAGEMENT -------------------
  function add_to_cart($user_id, $manager_id, $product_availability_id, $quantity) {
    include("../dbConn.php");

    // Check if a cart already exists for this user-manager combination
    $sql = "SELECT * FROM orders WHERE user_id='$user_id' AND manager_id='$manager_id' AND status='cart'";
    $orders = $conn->query($sql);

    if ($orders->num_rows > 0) {
        // Existing cart found
        foreach ($orders as $order) {
            $order_id = $order['order_id'];
        }
    } else {
        // Create new cart order
        $sql = "INSERT INTO orders(manager_id, user_id, status, date) VALUES('$manager_id', '$user_id', 'Cart', NOW())";
        $conn->query($sql);
        $order_id = $conn->insert_id;
    }

    // Check if product already in cart
    $sql = "SELECT * FROM order_items WHERE product_availability_id='$product_availability_id' AND order_id='$order_id'";
    $order_items = $conn->query($sql);

    if ($order_items->num_rows > 0) {
        // Update quantity
        $sql = "UPDATE order_items SET quantity = quantity + '$quantity' WHERE product_availability_id='$product_availability_id' AND order_id='$order_id'";
        if ($conn->query($sql) === TRUE) {
            return "../common/msg.php?msg=Product updated To Cart&color=text-success";
        } else {
            return "../common/msg.php?msg=Something Went Wrong&color=text-danger";
        }
    } else {
        // Insert new item
        $sql = "INSERT INTO order_items(product_availability_id, order_id, quantity) VALUES('$product_availability_id', '$order_id', '$quantity')";
        if ($conn->query($sql) === TRUE) {
            return "../common/msg.php?msg=Product Added To Cart&color=text-success";
        } else {
            return "../common/msg.php?msg=Something Went Wrong " . $conn->error . "&color=text-danger";
        }
    }
  }

  // ------------------- ORDER MANAGEMENT -------------------
  function cancel_order($order_id, $payment_id) {
    include("../dbConn.php");

    // Cancel order and refund payment
    $sql1 = "UPDATE orders SET status='Order Cancelled' WHERE order_id='$order_id'";
    $sql2 = "UPDATE payments SET status='Refunded' WHERE payment_id='$payment_id'";

    $conn->query($sql1);
    if ($conn->query($sql2) === TRUE) {
        return "../common/msg.php?msg=Order Cancelled and Payment Refunded&color=text-success";
    } else {
        return "../common/msg.php?msg=Something Went Wrong " . $conn->error . " &color=text-danger";
    }
  }

  function toggle_manager_status($manager_id) {
    include("../dbConn.php");

    // Toggle manager status (Authorized  UnAuthorized)
    $sql = "SELECT * FROM managers WHERE manager_id='$manager_id'";
    $results = $conn->query($sql);

    foreach ($results as $result) {
        if ($result['status'] == 'Authorized') {
            $update_sql = "UPDATE managers SET status='UnAuthorized' WHERE manager_id='$manager_id'";
        } else {
            $update_sql = "UPDATE managers SET status='Authorized' WHERE manager_id='$manager_id'";
        }

        if ($conn->query($update_sql) === TRUE) {
            return "../common/view_manager.php";
        } else {
            return "../common/msg.php?msg=Something Went Wrong&color=text-danger";
        }
    }
    return "../common/msg.php?msg=Manager Not Found&color=text-danger";
  }

  function mark_order_delivered($order_id) {
    include("../dbConn.php");
    // Update order status to Delivered
    $sql = "UPDATE orders SET status='Delivered' WHERE order_id='$order_id'";
    if ($conn->query($sql) === TRUE) {
        return "../common/msg.php?msg=Order Delivered&color=text-success";
    } else {
        return "../common/msg.php?msg=Something Went Wrong " . $conn->error . " &color=text-danger";
    }
  } 

  function mark_order_dispatched($order_id) {
    include("../dbConn.php");
    // Update order status to Dispatched
    $sql = "UPDATE orders SET status='Dispatched' WHERE order_id='$order_id'";
    if ($conn->query($sql) === TRUE) {
        return "../common/msg.php?msg=Order Dispatched&color=text-success";
    } else {
        return "../common/msg.php?msg=Something Went Wrong " . $conn->error . " &color=text-danger";
    }
  }

  // ------------------- MANAGER LOGIN -------------------
  function manager_login($email, $password) {
    include("../dbConn.php");
    session_start();

    // 1. Fetch manager by email only
    $sql = "SELECT * FROM managers WHERE email='$email'";
    $results = $conn->query($sql);

    if ($results->num_rows === 0) {
        return "../common/msg.php?msg=Invalid Login Details&color=text-danger";
    }

    // 2. Fetch manager data
    $row = $results->fetch_assoc();
    $hashedPasswordFromDB = $row['password'];

    // 3. Verify password
    if (!password_verify($password, $hashedPasswordFromDB)) {
        return "../common/msg.php?msg=Invalid Login Details&color=text-danger";
    }

    // 4. Check account status
    if ($row["status"] === 'UnAuthorized') {
        return "../common/msg.php?msg=Your Account not Verified&color=text-primary";
    }

    // 5. Login successful
    $_SESSION["role"] = 'manager';
    $_SESSION["manager_id"] = $row["manager_id"];
    return "../manager/manager_home.php";
}

  // ------------------- PAYMENTS -------------------
  function process_payment($order_id, $payment_type, $card_number, $holder_name, $cvv, $expiry_date, $total_price) {
    include("../dbConn.php");
   
    // Insert payment 
    $sql = "INSERT INTO payments (payment_type, card_number, holder_name, cvv, expiry_date, amount, status, order_id)
            VALUES ('$payment_type', '$card_number', '$holder_name', '$cvv', '$expiry_date', '$total_price', 'Paid', '$order_id')";
    
    if ($conn->query($sql) === TRUE) {
        // Update order status
        $conn->query("UPDATE orders SET status='Ordered' WHERE order_id='$order_id'");

        // Reduce stock from availability
        $sql_items = "SELECT * FROM order_items WHERE order_id='$order_id'";
        $order_items = $conn->query($sql_items);

        foreach ($order_items as $order_item) {
            $update_qty = "UPDATE product_availability 
                           SET quantity = quantity - '{$order_item['quantity']}'
                           WHERE product_availability_id = '{$order_item['product_availability_id']}'";

            if (!$conn->query($update_qty)) {
                return "../common/msg.php?msg=Something Went Wrong " . $conn->error . "&color=text-danger";
            }
        }
        return "../common/msg.php?msg=Payment Successful&color=text-success";
    } else {
        return "../common/msg.php?msg=Something Went Wrong " . $conn->error . " &color=text-danger";
    }
  }

  // ------------------- REVIEWS -------------------
  function add_review($user_id, $rating, $review, $order_id) {
    include("../dbConn.php");

    // Insert user review
    $sql = "INSERT INTO reviews (rating, review, user_id, order_id) 
            VALUES ('$rating', '$review', '$user_id', '$order_id')";

    if ($conn->query($sql) === TRUE) {
        // Update order status after review
        $update = "UPDATE orders SET status='Reviewed' WHERE order_id='$order_id'";
        $conn->query($update);
        return "Thank you for your Review";
    } else {
        return "Something Went Wrong " . $conn->error . " &color=text-danger";
    }
  } 
}
?>
