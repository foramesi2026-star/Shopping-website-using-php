<?php
session_start();  //storing data in session while browsing website
include "db.php"; //connection to database

/* ===== CART INIT ===== */
if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = []; //initialzing cart in array
}

/* ===== FETCH PRODUCTS ===== */
$products = [];

$result = $conn->query("SELECT * FROM products"); //fetches all the products from products table in database

while($row = $result->fetch_assoc())  //converts rows of products table into array
{
    $products[$row['id']] = [
        "name" => $row['name'],
        "price" => $row['price'],
        "image" => "images/".$row['image'],
        "category" => $row['category'],
        "sizes" => ["S","M","L","XL","XXL"]
    ];
}

/* ===== ADD TO CART ===== */
if(isset($_GET['add'], $_GET['qty'], $_GET['size'])) // checks for all three values 
{
    $id = (int)$_GET['add'];  //coverts id into num
    $qty = max(1, (int)$_GET['qty']); //checks for quantity to e 1 so prevents 0 or negative
    $size = $_GET['size'];

    $found = false;

    foreach($_SESSION['cart'] as $key => $item)  //goes through each item
{
        if($item['id']==$id && $item['size']==$size)
{
            $_SESSION['cart'][$key]['qty'] += $qty;
            $found = true;
        }
    }

    if(!$found){
        $_SESSION['cart'][] = ["id"=>$id,"qty"=>$qty,"size"=>$size];
    }
}

/* ===== REMOVE ===== */
if(isset($_GET['remove'], $_GET['size'])){
    foreach($_SESSION['cart'] as $key=>$item){
        if($item['id']==$_GET['remove'] && $item['size']==$_GET['size']){
            unset($_SESSION['cart'][$key]);
        }
    }
}

/* ===== CLEAR ===== */
if(isset($_GET['clear'])){
    $_SESSION['cart']=[];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Your Cart</title>

<style>
body{
    font-family:'Segoe UI';
    background:#faf9f7;
    margin:0;
}

/* NAV */
.navbar{
    background:#111;
    color:#fff;
    padding:15px;
    display:flex;
    justify-content:space-between;
}
.brand{
    color:#e8c47c;
    font-size:24px;
}

/* CART BOX */
.cart-box{
    background:#fff;
    margin:30px auto;
    padding:20px;
    max-width:850px;
    border-radius:10px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

/* CART ITEM */
.cart-item{
    display:flex;
    align-items:center;
    gap:15px;
    padding:15px 0;
    border-bottom:1px solid #eee;
}

/* IMAGE */
.cart-item img{
    width:80px;
    height:80px;
    object-fit:cover;
    border-radius:8px;
}

/* DETAILS */
.details{
    flex:1;
}

/* PRICE */
.price{
    text-align:right;
}

/* BUTTONS */
.btn{
    background:#111;
    color:#e8c47c;
    padding:10px 15px;
    text-decoration:none;
    margin:5px;
    display:inline-block;
    border-radius:5px;
}

/* EMPTY */
.empty{
    text-align:center;
    padding:20px;
    color:#888;
}
</style>
</head>

<body>

<!-- NAV -->
<nav class="navbar">
    <div class="brand">StyleVault</div>
</nav>

<div class="cart-box">
<h2>Your Cart 🛒</h2>

<?php
$total = 0;

if(!empty($_SESSION['cart'])):

foreach($_SESSION['cart'] as $item):

if(!isset($products[$item['id']])) continue;

$p = $products[$item['id']];
$sub = $p['price'] * $item['qty'];
$total += $sub;
?>

<div class="cart-item">

    <!-- IMAGE -->
    <img src="<?= $p['image'] ?>" alt="product">

    <!-- DETAILS -->
    <div class="details">
        <b><?= $p['name'] ?></b><br>
        Size: <?= $item['size'] ?><br>
        Qty: <?= $item['qty'] ?>
    </div>

    <!-- PRICE -->
    <div class="price">
        ₹<?= $sub ?><br>
        <a href="cart.php?remove=<?= $item['id'] ?>&size=<?= $item['size'] ?>">❌ Remove</a>
    </div>

</div>

<?php endforeach; ?>

<hr>

<h3>Total: ₹<?= $total ?></h3>

<a href="cart.php?clear=true" class="btn">Clear Cart</a>
<a href="checkout.php" class="btn">Checkout</a>

<?php else: ?>

<div class="empty">
<p>Your cart is empty 😢</p>
</div>

<?php endif; ?>

</div>

<div style="text-align:center;margin-bottom:20px;">
<a href="HOMEE.php" style="color:#555;text-decoration:none;">⬅ Back to Home Page</a>
</div>

</body>
</html>