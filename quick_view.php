<?php
session_start();
include 'components/connect.php';

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} else {
    $user_id = '';
}

include 'components/wishlist_cart.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quick View</title>

    <!-- Font Awesome CDN link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

    <!-- Custom CSS file link -->
    <link rel="stylesheet" href="css/style.css">

    <style>

        .review-box {
            border: 1px solid #ccc;
            padding: 15px;
            margin-top: 10px;
            border-radius: 5px;
            background-color: #f9f9f9;
        }

        .review-rating {
            color: #ffcc00;
        }

        .review-rating .fa-star {
            font-size: 18px;
            color: #ffcc00;
        }

        .review-rating .fa-star.active {
            color: #ffcc00;
        }

        .review-box p {
            margin: 5px 0;
            font-size: 3rem;
        }

        .review-box p small {
            color: #666;
            font-size: 20px;
        }
    </style>
</head>

<body>

    <?php include 'components/user_header.php'; ?>

    <section class="quick-view container">
        <h1 class="heading">Quick View</h1>

        <?php
        $pid = $_GET['pid'];
        $select_products = $conn->prepare("SELECT * FROM `products` WHERE id = ?");
        $select_products->execute([$pid]);
        if ($select_products->rowCount() > 0) {
            while ($fetch_product = $select_products->fetch(PDO::FETCH_ASSOC)) {
                ?>
                <form action="" method="post" class="box">
                    <input type="hidden" name="pid" value="<?= $fetch_product['id']; ?>">
                    <input type="hidden" name="name" value="<?= $fetch_product['name']; ?>">
                    <input type="hidden" name="price" value="<?= $fetch_product['price']; ?>">
                    <input type="hidden" name="image" value="<?= $fetch_product['image_01']; ?>">
                    <div class="row">
                        <div class="image-container">
                            <div class="main-image">
                                <img src="uploaded_img/<?= $fetch_product['image_01']; ?>" alt="">
                            </div>
                            <div class="sub-image">
                                <img src="uploaded_img/<?= $fetch_product['image_01']; ?>" alt="">
                                <img src="uploaded_img/<?= $fetch_product['image_02']; ?>" alt="">
                                <img src="uploaded_img/<?= $fetch_product['image_03']; ?>" alt="">
                                <!-- Lorem ipsum dolor sit amet consectetur adipisicing elit. Sunt, quis? -->
                            </div>
                        </div>
                        <div class="content">
                            <div class="name"><?= $fetch_product['name']; ?></div>
                            <div class="flex">
                                <div class="price"><span>$</span><?= $fetch_product['price']; ?><span>/-</span></div>
                                <input type="number" name="qty" class="qty" min="1" max="99"
                                    onkeypress="if(this.value.length == 2) return false;" value="1">
                            </div>
                            <div class="details"><?= $fetch_product['details']; ?></div>
                            <div class="flex-btn">
                                <input type="submit" value="Add to Cart" class="btn" name="add_to_cart">
                                <input class="option-btn" type="submit" name="add_to_wishlist" value="Add to Wishlist">
                            </div>
                        </div>
                    </div>
                </form>
                <?php
            }
        } else {
            echo '<p class="empty">No products added yet!</p>';
        }

        // Fetch and display ratings/reviews with username
        $select_ratings = $conn->prepare("SELECT r.*, u.name FROM `ratings` r JOIN `users` u ON r.user_id = u.id WHERE r.product_id = ? ORDER BY r.review_date DESC");
        $select_ratings->execute([$pid]);
        if ($select_ratings->rowCount() > 0) {
            echo '<h2 class="heading" >Reviews</h2>';
            while ($fetch_rating = $select_ratings->fetch(PDO::FETCH_ASSOC)) {
                ?>
                <div class="review-box">
                    <div class="review-rating">
                        <?php for ($i = 0; $i < $fetch_rating['rating']; $i++): ?>
                            <i class="fa fa-star active"></i>
                        <?php endfor; ?>
                        <?php for ($i = $fetch_rating['rating']; $i < 5; $i++): ?>
                            <i class="fa fa-star"></i>
                        <?php endfor; ?>
                    </div>
                    <p><?= htmlspecialchars($fetch_rating['review']); ?></p>
                    <p><small>By <?= htmlspecialchars($fetch_rating['name']); ?> on
                            <?= htmlspecialchars($fetch_rating['review_date']); ?></small></p>
                </div>
                <?php
            }
        } else {
            echo '<p class="empty">No reviews yet!</p>';
        }
        ?>

    </section>

    <?php include 'components/footer.php'; ?>

    <script src="js/script.js"></script>

</body>

</html>