<?php
session_start();

// Initialize cart
if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

// PRODUCTS
$products = [
    1 => ["name"=>"T-Shirt 1", "price"=>500, "image"=>"t1.jpeg", "category"=>"T-Shirt"],
    2 => ["name"=>"T-Shirt 2", "price"=>520, "image"=>"t2.jpeg", "category"=>"T-Shirt"],
    3 => ["name"=>"T-Shirt 3", "price"=>530, "image"=>"t3.jpeg", "category"=>"T-Shirt"],
    4 => ["name"=>"T-Shirt 4", "price"=>540, "image"=>"t4.jpeg", "category"=>"T-Shirt"],
    5 => ["name"=>"T-Shirt 5", "price"=>550, "image"=>"t5.jpeg", "category"=>"T-Shirt"],
    6 => ["name"=>"T-Shirt 6", "price"=>560, "image"=>"t6.jpeg", "category"=>"T-Shirt"],
    7 => ["name"=>"T-Shirt 7", "price"=>570, "image"=>"t7.jpeg", "category"=>"T-Shirt"],
    8 => ["name"=>"T-Shirt 8", "price"=>580, "image"=>"t8.jpeg", "category"=>"T-Shirt"],
    9 => ["name"=>"T-Shirt 9", "price"=>590, "image"=>"t9.jpeg", "category"=>"T-Shirt"],
    10 => ["name"=>"T-Shirt 10", "price"=>600, "image"=>"t10.jpeg", "category"=>"T-Shirt"],
    11 => ["name"=>"T-Shirt 11", "price"=>610, "image"=>"t11.jpeg", "category"=>"T-Shirt"],
    12 => ["name"=>"T-Shirt 12", "price"=>620, "image"=>"t12.jpeg", "category"=>"T-Shirt"],
    13 => ["name"=>"T-Shirt 13", "price"=>630, "image"=>"t13.jpeg", "category"=>"T-Shirt"],
    14 => ["name"=>"T-Shirt 14", "price"=>640, "image"=>"t14.jpeg", "category"=>"T-Shirt"],
    15 => ["name"=>"T-Shirt 15", "price"=>650, "image"=>"t15.jpeg", "category"=>"T-Shirt"],

    16 => ["name"=>"Shoes 1", "price"=>1200, "image"=>"s1.jpeg", "category"=>"Shoes"],
    17 => ["name"=>"Shoes 2", "price"=>1500, "image"=>"s2.jpeg", "category"=>"Shoes"],
    18 => ["name"=>"Shoes 3", "price"=>1700, "image"=>"s3.jpeg", "category"=>"Shoes"],
    19 => ["name"=>"Shoes 4", "price"=>1800, "image"=>"s4.jpeg", "category"=>"Shoes"],
    20 => ["name"=>"Shoes 5", "price"=>1300, "image"=>"s5.jpeg", "category"=>"Shoes"],
    21 => ["name"=>"Shoes 6", "price"=>1900, "image"=>"s6.jpeg", "category"=>"Shoes"],
    22 => ["name"=>"Shoes 7", "price"=>2000, "image"=>"s7.jpeg", "category"=>"Shoes"],
    23 => ["name"=>"Shoes 8", "price"=>1400, "image"=>"s8.jpeg", "category"=>"Shoes"],
    24 => ["name"=>"Shoes 9", "price"=>1350, "image"=>"s9.jpeg", "category"=>"Shoes"],
    25 => ["name"=>"Shoes 10", "price"=>600, "image"=>"s10.jpeg", "category"=>"Shoes"],
    26 => ["name"=>"Shoes 11", "price"=>1000, "image"=>"s11.jpeg", "category"=>"Shoes"],
    27 => ["name"=>"Shoes 12", "price"=>900, "image"=>"s12.jpeg", "category"=>"Shoes"],
    28 => ["name"=>"Shoes 13", "price"=>800, "image"=>"s13.jpeg", "category"=>"Shoes"],
    30 => ["name"=>"Shoes 14", "price"=>1300, "image"=>"s14.jpeg", "category"=>"Shoes"],
    31 => ["name"=>"Shoes 15", "price"=>1250, "image"=>"s15.jpeg", "category"=>"Shoes"],
    32 => ["name"=>"Watch 1", "price"=>900, "image"=>"w1.jpeg", "category"=>"Watch"],
    33 => ["name"=>"Watch 2", "price"=>1000, "image"=>"w2.jpeg", "category"=>"Watch"],
    34 => ["name"=>"Watch 3", "price"=>1900, "image"=>"w3.jpeg", "category"=>"Watch"],
    35 => ["name"=>"Watch 4", "price"=>1100, "image"=>"w4.jpeg", "category"=>"Watch"],
    36 => ["name"=>"Watch 5", "price"=>500, "image"=>"w5.jpeg", "category"=>"Watch"],
    37 => ["name"=>"Watch 6", "price"=>800, "image"=>"w6.jpeg", "category"=>"Watch"],
    38 => ["name"=>"Watch 7", "price"=>450, "image"=>"w7.jpeg", "category"=>"Watch"],
    39 => ["name"=>"Watch 8", "price"=>950, "image"=>"w8.jpeg", "category"=>"Watch"],
    40 => ["name"=>"Watch 9", "price"=>1450, "image"=>"w9.jpeg", "category"=>"Watch"],
    41 => ["name"=>"Watch 10", "price"=>1200, "image"=>"w10.jpeg", "category"=>"Watch"],
    42 => ["name"=>"Watch 11", "price"=>1700, "image"=>"w11.jpeg", "category"=>"Watch"],
    43 => ["name"=>"Watch 12", "price"=>1600, "image"=>"w12.jpeg", "category"=>"Watch"],
    44 => ["name"=>"Watch 13", "price"=>1350, "image"=>"w13.jpeg", "category"=>"Watch"],
    45 => ["name"=>"Watch 14", "price"=>1250, "image"=>"w14.jpeg", "category"=>"Watch"],
    46 => ["name"=>"Watch 15", "price"=>1500, "image"=>"w15.jpeg", "category"=>"Watch"],
    47 => ["name"=>"Bag 1", "price"=>700, "image"=>"b1.jpeg", "category"=>"Bag"],
    48 => ["name"=>"Bag 2", "price"=>800, "image"=>"b2.jpeg", "category"=>"Bag"],
    49 => ["name"=>"Bag 3", "price"=>900, "image"=>"b3.jpeg", "category"=>"Bag"],
    50 => ["name"=>"Bag 4", "price"=>600, "image"=>"b4.jpeg", "category"=>"Bag"],
    51 => ["name"=>"Bag 5", "price"=>500, "image"=>"b5.jpeg", "category"=>"Bag"],
    52 => ["name"=>"Bag 6", "price"=>750, "image"=>"b6.jpeg", "category"=>"Bag"],
    53 => ["name"=>"Bag 7", "price"=>850, "image"=>"b7.jpeg", "category"=>"Bag"],
    54 => ["name"=>"Bag 8", "price"=>1000, "image"=>"b8.jpeg", "category"=>"Bag"],
    55 => ["name"=>"Bag 9", "price"=>500, "image"=>"b9.jpeg", "category"=>"Bag"],
    56 => ["name"=>"Bag 10", "price"=>700, "image"=>"b10.jpeg", "category"=>"Bag"],
    57 => ["name"=>"Bag 11", "price"=>600, "image"=>"b11.jpeg", "category"=>"Bag"],
    58 => ["name"=>"Bag 12", "price"=>400, "image"=>"b12.jpeg", "category"=>"Bag"],
    59 => ["name"=>"Bag 13", "price"=>900, "image"=>"b13.jpeg", "category"=>"Bag"],
    60 => ["name"=>"Bag 14", "price"=>400, "image"=>"b14.jpeg", "category"=>"Bag"],
    61 => ["name"=>"Bag 15", "price"=>1100, "image"=>"b15.jpeg", "category"=>"Bag"],
   ];


// ADD TO CART WITH SIZE
if(isset($_GET['add'], $_GET['qty'], $_GET['size'])){
    $id = (int)$_GET['add'];
    $qty = max(1, (int)$_GET['qty']);
    $size = $_GET['size'];

    $found = false;

    foreach($_SESSION['cart'] as $key => $item){
        if($item['id'] == $id && $item['size'] == $size){
            $_SESSION['cart'][$key]['qty'] += $qty;
            $found = true;
            break;
        }
    }

    if(!$found){
        $_SESSION['cart'][] = ["id"=>$id, "qty"=>$qty, "size"=>$size];
    }
}


// REMOVE ITEM (BY SIZE)
if(isset($_GET['remove'], $_GET['size'])){
    $rid = (int)$_GET['remove'];
    $rsize = $_GET['size'];

    foreach($_SESSION['cart'] as $key => $item){
        if($item['id'] == $rid && $item['size'] == $rsize){
            unset($_SESSION['cart'][$key]);
        }
    }
}


// CLEAR CART
if(isset($_GET['clear'])){
    $_SESSION['cart'] = [];
}

// CATEGORY
$category = $_GET['category'] ?? "All";
$total = 0;
?>

