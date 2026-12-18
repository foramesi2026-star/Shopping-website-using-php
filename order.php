<?php
session_start();

$status = "";

// Demo cart (remove if already exists)
if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [
        ["id"=>1,"qty"=>2,"size"=>"M"],
        ["id"=>2,"qty"=>1,"size"=>"L"]
    ];
}

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $name = htmlspecialchars(trim($_POST['name']));
    $phone = htmlspecialchars(trim($_POST['phone']));
    $email = htmlspecialchars(trim($_POST['email']));
    $address = htmlspecialchars(trim($_POST['address']));

    // VALIDATION
    if(empty($name) || empty($phone) || empty($email) || empty($address)){
        $status = "empty";
    }
    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $status = "invalid";
    }
    elseif(empty($_SESSION['cart'])){
        $status = "cart_empty";
    }
    else{

        $total = 0;
        $order_details = "";

        foreach($_SESSION['cart'] as $item){
            $order_details .= "Product ".$item['id']." | Qty: ".$item['qty']." | Size: ".$item['size']."\n";
            $total += $item['qty'] * 500;
        }

        // EMAIL HEADERS
        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8\r\n";
        $headers .= "From: Your Store <dollymotwani21@gmail.com>\r\n";

        // ADMIN MAIL
        $adminMsg = "
        <h2>New Order 🛒</h2>
        <pre>$order_details</pre>
        <b>Total: ₹$total</b><br><br>
        Name: $name<br>Phone: $phone<br>Email: $email<br>Address: $address
        ";

        $adminMail = mail("dollymotwani21@gmail.com","New Order",$adminMsg,$headers);

        // CUSTOMER MAIL
        $custMsg = "
        <html>
        <body style='font-family:Arial;background:#f4f4f4;padding:20px;'>
        <div style='max-width:500px;margin:auto;background:#fff;padding:20px;border-radius:10px;'>
        <h2>Order Confirmed 🎉</h2>
        <p>Hello <b>$name</b>,</p>
        <p>Your order is placed successfully.</p>
        <pre>$order_details</pre>
        <b>Total: ₹$total</b>
        <p>Thank you ❤️</p>
        </div>
        </body>
        </html>
        ";

        $customerMail = mail($email,"Order Confirmation",$custMsg,$headers);

        if($adminMail){
            $status = "success";
            unset($_SESSION['cart']);
        } else {
            $status = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Checkout</title>

<style>
body{
    font-family:'Segoe UI';
    background:linear-gradient(135deg,#667eea,#764ba2);
    margin:0;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

/* FORM */
.form-box{
    background:#fff;
    padding:30px;
    border-radius:15px;
    width:320px;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

h2{text-align:center;}

input, textarea{
    width:100%;
    padding:10px;
    margin:8px 0;
    border-radius:8px;
    border:1px solid #ccc;
}

button{
    width:100%;
    padding:12px;
    background:#667eea;
    color:#fff;
    border:none;
    border-radius:25px;
    cursor:pointer;
}

/* STATUS */
.status{text-align:center;margin-top:10px;}
.success{color:green;}
.error{color:red;}
.warning{color:orange;}

/* POPUP */
.popup{
    position:fixed;
    top:0;left:0;
    width:100%;height:100%;
    background:rgba(0,0,0,0.6);
    display:none;
    justify-content:center;
    align-items:center;
}

.popup-box{
    background:#fff;
    padding:25px;
    border-radius:10px;
    text-align:center;
}
</style>

</head>

<body>

<body>

<div class="form-box">

<h2>Checkout 🛍️</h2>

<?php if($status != "success"){ ?>
<form method="POST">
    <input type="text" name="name" placeholder="Name">
    <input type="text" name="phone" placeholder="Phone">
    <input type="email" name="email" placeholder="Email">
    <textarea name="address" placeholder="Address"></textarea>
    <button type="submit">Place Order</button>
</form>
<?php } ?>

<div class="status">
<?php
if($status=="success"){
    echo "<p class='success'>✅ Order Placed Successfully</p>";
    echo "<script>
        setTimeout(()=>{document.getElementById('popup').style.display='flex';},300);
    </script>";
}
elseif($status=="empty"){
    echo "<p class='warning'>⚠ Fill all fields</p>";
}
elseif($status=="invalid"){
    echo "<p class='warning'>⚠ Invalid email</p>";
}
elseif($status=="cart_empty"){
    echo "<p class='warning'>⚠ Cart empty</p>";
}
elseif($status=="error"){
    echo "<p class='error'>❌ Email failed</p>";
}
?>
</div>

</div>

<!-- ✅ POPUP (OUTSIDE BOX) -->
<div id="popup" class="popup">
    <div class="popup-box">
        <h2>🎉 Order Confirmed!</h2>
        <p>Your order has been placed successfully.</p>

        <button onclick="closePopup()">OK</button>
    </div>
</div>

<script>
function closePopup(){
    document.getElementById("popup").style.display="none";
}
</script>
</body>