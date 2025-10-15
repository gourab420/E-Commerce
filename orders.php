<?php

include 'components/connect.php';

session_start();

if (isset($_GET['success'])) {
   echo '<p class="success">' . htmlspecialchars($_GET['success']) . '</p>';
}
if (isset($_GET['error'])) {
   echo '<p class="error">' . htmlspecialchars($_GET['error']) . '</p>';
}

if (isset($_SESSION['user_id'])) {
   $user_id = $_SESSION['user_id'];
} else {
   $user_id = '';
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Orders</title>

   <!-- Font Awesome CDN link -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- Custom CSS file link -->
   <link rel="stylesheet" href="css/style.css">

   <style>
      /* Styling for review form */
      .product-review {
         margin-top: 20px;
         padding: 15px;
         border: 1px solid #ddd;
         border-radius: 8px;
         background-color: #f9f9f9;
      }

      .product-review p {
         margin-bottom: 10px;
         font-weight: bold;
      }

      .product-review label {
         display: block;
         margin-bottom: 5px;
         font-weight: 600;
      }

      .product-review input[type="text"],
      .product-review textarea {
         width: 100%;
         padding: 10px;
         border: 1px solid #ccc;
         border-radius: 4px;
         margin-bottom: 15px;
      }

      .product-review button {
         padding: 10px 15px;
         border: none;
         border-radius: 5px;
         background-color: #28a745;
         color: white;
         font-size: 16px;
         cursor: pointer;
         transition: background-color 0.3s;
      }

      .product-review button:hover {
         background-color: #218838;
      }

      .star-rating i {
         font-size: 24px;
         color: #ccc;
         cursor: pointer;
      }

      .star-rating i.active {
         color: #f5b301;
      }
   </style>

</head>

<body>

   <?php include 'components/user_header.php'; ?>

   <section class="orders container">

      <h1 class="heading">Placed Orders</h1>

      <div class="box-container">

         <?php
         if ($user_id == '') {
            echo '<p class="empty">Please login to see your orders</p>';
         } else {
            $select_orders = $conn->prepare("SELECT * FROM orders WHERE user_id = ?");
            $select_orders->execute([$user_id]);
            if ($select_orders->rowCount() > 0) {
               while ($fetch_orders = $select_orders->fetch(PDO::FETCH_ASSOC)) {
                  $order_id = $fetch_orders['id'];
                  $product_id = $fetch_orders['product_id'];
                  ?>
                  <div class="box">
                     <p>Placed on : <span><?= $fetch_orders['placed_on']; ?></span></p>
                     <p>Name : <span><?= $fetch_orders['name']; ?></span></p>
                     <p>Email : <span><?= $fetch_orders['email']; ?></span></p>
                     <p>Number : <span><?= $fetch_orders['number']; ?></span></p>
                     <p>Address : <span><?= $fetch_orders['address']; ?></span></p>
                     <p>Payment method : <span><?= $fetch_orders['method']; ?></span></p>
                     <p>Your orders : <span><?= $fetch_orders['total_products']; ?></span></p>
                     <p>Total price : <span><?= $fetch_orders['total_price']; ?>/-</span></p>
                     <p>Payment status : <span style="color:<?php if ($fetch_orders['payment_status'] == 'pending') {
                        echo 'red';
                     } else {
                        echo 'green';
                     }
                     ; ?>"><?= $fetch_orders['payment_status']; ?></span></p>

                     <!-- Review Form -->
                     <?php
                     if ($fetch_orders['payment_status'] == 'completed') {
                        // Check if the review already exists
                        $check_review = $conn->prepare("SELECT * FROM ratings WHERE order_id = ? AND user_id = ? AND product_id = ?");
                        $check_review->execute([$order_id, $user_id, $product_id]);

                        if ($check_review->rowCount() > 0) {
                           // Review already exists
                           echo '<p class="review-not-allowed">You have already reviewed this product.</p>';
                        } else {
                           // Show the review form if no review exists
                           ?>
                           <div class="product-review">
                              <p>Leave a review for a product in this order:</p>
                              <form action="submit_review.php" method="post">
                                 <input type="hidden" name="order_id" value="<?= $order_id; ?>">
                                 <input type="hidden" name="user_id" value="<?= $user_id; ?>">
                                 <input type="hidden" name="product_id" value="<?= $product_id; ?>">

                                 <label for="product_name">Product Name:</label>
                                 <input type="text" name="product_name" placeholder="Enter product name" required>

                                 <label for="rating">Rating:</label>
                                 <div class="star-rating">
                                    <input type="hidden" name="rating" id="rating-value-<?= $order_id; ?>" required>
                                    <i class="fa fa-star" data-value="1"></i>
                                    <i class="fa fa-star" data-value="2"></i>
                                    <i class="fa fa-star" data-value="3"></i>
                                    <i class="fa fa-star" data-value="4"></i>
                                    <i class="fa fa-star" data-value="5"></i>
                                 </div>

                                 <label for="review">Review:</label>
                                 <textarea name="review" rows="4" placeholder="Write your review..."></textarea>
                                 <button type="submit" class="btn">Submit Review</button>
                              </form>
                           </div>
                           <?php
                        }
                     } else {
                        echo '<p class="review-not-allowed">You can leave a review only for completed orders.</p>';
                     }
                     ?>
                  </div>
                  <?php
               }
            } else {
               echo '<p class="empty">No orders placed yet!</p>';
            }
         }
         ?>

      </div>

   </section>

   <?php include 'components/footer.php'; ?>

   <script src="js/script.js"></script>

   <!-- JavaScript for Star Rating -->
   <script>
      document.addEventListener('DOMContentLoaded', () => {
         document.querySelectorAll('.star-rating').forEach((ratingDiv) => {
            const stars = ratingDiv.querySelectorAll('i');
            const ratingInput = ratingDiv.querySelector('input[type="hidden"]');

            stars.forEach((star, index) => {
               star.addEventListener('click', () => {
                  const rating = index + 1;
                  ratingInput.value = rating;

                  stars.forEach((s, i) => {
                     s.classList.toggle('active', i < rating);
                  });
               });
            });
         });
      });
   </script>

</body>

</html>
