<?php
session_start();
include "db.php";

/* ===== CART INIT ===== */
if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

/* ===== FETCH PRODUCTS FROM DATABASE ===== */
$products = [];

$result = $conn->query("SELECT * FROM products");

while($row = $result->fetch_assoc()){

    $cat = strtolower($row['category']);
    $sizes = [];

    if(in_array($cat, ['top','tshirt','skirt','night dress'])){
        $sizes = ["S","M","L","XL"];
    }
    elseif($cat == 'jeans'){
        $sizes = ["28","30","32","34","36"];
    }
    elseif($cat == 'footwear'){
        $sizes = ["6","7","8","9","10"];
    }

    $products[$row['id']] = [
        "name" => $row['name'],
        "price" => $row['price'],
        "image" => "images/".$row['image'],
        "category" => $row['category'],
        "sizes" => $sizes
    ];
}

/* ===== ADD TO CART ===== */
if(isset($_GET['add'], $_GET['qty'], $_GET['size'])){
    $id = (int)$_GET['add'];
    $qty = max(1, (int)$_GET['qty']);
    $size = $_GET['size'];

    $found = false;

    foreach($_SESSION['cart'] as $key => $item){
        if($item['id']==$id && $item['size']==$size){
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

/* ===== CATEGORY ===== */
$category = $_GET['category'] ?? "All";

/* ===== CATEGORY LIST ===== */
$categories = ["All"];
foreach($products as $p){
    if(!in_array($p['category'],$categories)){
        $categories[] = $p['category'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>StyleVault</title>

<style>
body{font-family:sans-serif;background:#faf9f7;margin:0}

.navbar{
    background:#111;color:#fff;padding:15px;
    display:flex;justify-content:space-between;align-items:center;
}

.brand{color:#e8c47c;font-size:22px;font-weight:bold;}

.nav-links{display:flex;align-items:center;}

.nav-links a{color:#ccc;margin-left:20px;text-decoration:none;}
.nav-links a:hover{color:#fff;}

.nav-item{position:relative;margin-left:20px;cursor:pointer;}

.dropdown{
    display:none;position:absolute;top:35px;background:white;
    min-width:160px;border-radius:8px;
    box-shadow:0px 5px 15px rgba(0,0,0,0.2);
}

.dropdown a{display:block;padding:10px;color:#333;text-decoration:none;}
.dropdown a:hover{background:#e8c47c;}

.show{display:block;}

.products{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
    gap:20px;padding:20px;
}

.card{
    background:#fff;padding:15px;border:1px solid #ddd;
    text-align:center;border-radius:8px;
}

.card img{height:140px;object-fit:cover;}

.cart{
    background:#fff;padding:15px;margin:20px;
    border:1px solid #ddd;border-radius:8px;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">
<div class="brand">🛍 StyleVault</div>

<div class="nav-links">

<!-- CATEGORY DROPDOWN -->
<div class="nav-item" onclick="toggleDropdown()">
Categories
<div id="dropdownMenu" class="dropdown">
<?php foreach($categories as $cat): ?>
<a href="?category=<?= $cat ?>"><?= $cat ?></a>
<?php endforeach; ?>
</div>
</div>

<a href="index.php">HOME</a>
<a href="about.php">ABOUT</a>
<a href="contact.php">CONTACT</a>
<a href="feedback.php">FEEDBACK</a>
<a href="cart.php">CART</a>

</div>
</nav>

<!-- PRODUCTS -->
<div class="products">

<?php foreach($products as $id=>$p): ?>
<?php if($category=="All" || $p['category']==$category): ?>

<div class="card">
<img src="<?= $p['image'] ?>">
<h4><?= $p['name'] ?></h4>
<p>₹<?= $p['price'] ?></p>

<form method="GET">
<input type="hidden" name="add" value="<?= $id ?>">
<input type="hidden" name="category" value="<?= $category ?>">

<input type="number" name="qty" value="1" min="1">

<?php if(!empty($p['sizes'])): ?>
<select name="size" required>
    <option value="">Size</option>
    <?php foreach($p['sizes'] as $s): ?>
        <option value="<?= $s ?>"><?= $s ?></option>
    <?php endforeach; ?>
</select>
<?php else: ?>
<input type="hidden" name="size" value="NA">
<?php endif; ?>

<br><br>
<button type="submit">Add</button>
</form>

</div>

<?php endif; ?>
<?php endforeach; ?>

</div>

<!-- CART -->
<div class="cart">
<h3>Your Cart</h3>

<?php
$total=0;
foreach($_SESSION['cart'] as $item):
$p=$products[$item['id']];
$sub=$p['price']*$item['qty'];
$total+=$sub;
?>

<p>
<?= $p['name'] ?> (<?= $item['size'] ?>)
x<?= $item['qty'] ?> = ₹<?= $sub ?>
<a href="?remove=<?= $item['id'] ?>&size=<?= $item['size'] ?>"> ❌</a>
</p>

<?php endforeach; ?>

<hr>
<h4>Total: ₹<?= $total ?></h4>
<a href="?clear=true">Clear Cart</a>
</div>

<script>
function toggleDropdown(){
    document.getElementById("dropdownMenu").classList.toggle("show");
}

window.onclick = function(e){
    if (!e.target.closest('.nav-item')){
        document.getElementById("dropdownMenu").classList.remove("show");
    }
}
</script>

</body>
</html> 