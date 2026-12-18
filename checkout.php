<?php
session_start();
include "db.php";

/* ===== CART INIT ===== */
if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

/* ===== FETCH PRODUCTS ===== */
$products = [];

$result = $conn->query("SELECT * FROM products");

while($row = $result->fetch_assoc()){
    $products[$row['id']] = [
        "name" => $row['name'],
        "price" => $row['price'],
        "image" => "images/".$row['image'],
        "category" => $row['category'],
        "sizes" => ["S","M","L","XL","XXL"]
    ];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Checkout</title>

<style>
body{
    font-family:'Segoe UI';
    background:#faf9f7;
    margin:0;
}

/* CONTAINER */
.container{
    max-width:900px;
    margin:30px auto;
    display:flex;
    gap:20px;
}

/* BOX */
.box{
    background:#fff;
    padding:20px;
    border-radius:10px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

/* LEFT (SUMMARY) */
.summary{
    flex:2;
}

/* RIGHT (FORM) */
.form-box{
    flex:1;
}

/* ITEM */
.item{
    display:flex;
    align-items:center;
    gap:15px;
    padding:10px 0;
    border-bottom:1px solid #eee;
}

.item img{
    width:70px;
    height:70px;
    border-radius:8px;
    object-fit:cover;
}

/* FORM */
input, textarea{
    width:100%;
    padding:10px;
    margin:10px 0;
    border-radius:6px;
    border:1px solid #ccc;
}

button{
    width:100%;
    padding:12px;
    background:#111;
    color:#fff;
    border:none;
    border-radius:25px;
    cursor:pointer;
}

/* TOTAL */
.total{
    font-size:18px;
    font-weight:bold;
    margin-top:10px;
}

/* EMPTY */
.empty{
    text-align:center;
    color:#888;
}
</style>
</head>

<body>

<div class="container">

<!-- LEFT SIDE: ORDER SUMMARY -->
<div class="box summary">
<h2>🧾 Order Summary</h2>

<?php
$total = 0;

if(!empty($_SESSION['cart'])):

foreach($_SESSION['cart'] as $item):

if(!isset($products[$item['id']])) continue;

$p = $products[$item['id']];
$sub = $p['price'] * $item['qty'];
$total += $sub;
?>

<div class="item">
    <img src="<?= $p['image'] ?>">
    
    <div>
        <b><?= $p['name'] ?></b><br>
        Size: <?= $item['size'] ?><br>
        Qty: <?= $item['qty'] ?>
    </div>

    <div style="margin-left:auto;">
        ₹<?= $sub ?>
    </div>
</div>

<?php endforeach; ?>

<div class="total">Total: ₹<?= $total ?></div>

<?php else: ?>

<div class="empty">
    <p>Your cart is empty 😢</p>
</div>

<?php endif; ?>

</div>

<!-- RIGHT SIDE: CHECKOUT FORM -->
<div class="box form-box">
<h2>📦 Checkout</h2>

<form method="POST" action="order.php">

<input type="text" name="name" placeholder="Full Name" required>

<input type="text" name="phone" placeholder="Phone Number" required>

<input type="email" name="email" placeholder="Email" required>

<textarea name="address" placeholder="Address" required></textarea>

<button type="submit">Place Order</button>

</form>

</div>

</div>

<div style="text-align:center;margin-bottom:20px;">
<a href="HOMEE.php" style="text-decoration:none;color:#555;">⬅ Back to Home</a>
</div>

</body>
</html>