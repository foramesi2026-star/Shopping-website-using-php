<?php
session_start();

/* ===== STORE FEEDBACK ===== */
if(!isset($_SESSION['feedbacks'])){
    $_SESSION['feedbacks'] = [];
}

$msg = "";

/* ===== SUBMIT FEEDBACK ===== */
if(isset($_POST['send'])){
    $name = $_POST['name'];
    $message = $_POST['message'];

    $_SESSION['feedbacks'][] = [
        "name"=>$name,
        "message"=>$message
    ];

    $msg = "Thank you for your feedback ❤️";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Feedback - StyleVault</title>

<style>
body{font-family:sans-serif;background:#faf9f7}

/* NAV */
.navbar{background:#111;color:#fff;padding:15px;display:flex;justify-content:space-between}
.brand{color:#e8c47c;font-size:24px}

/* CONTAINER */
.container{
max-width:600px;
margin:40px auto;
background:#fff;
padding:25px;
border:1px solid #ddd;
}

/* INPUTS */
input, textarea{
width:100%;
padding:10px;
margin:10px 0;
border:1px solid #ccc;
}

button{
background:#111;
color:#e8c47c;
padding:10px;
border:none;
width:100%;
cursor:pointer;
}

/* FEEDBACK LIST */
.feedback{
background:#f5f5f5;
padding:10px;
margin:10px 0;
border-left:4px solid #e8c47c;
}

.success{
color:green;
text-align:center;
margin-bottom:10px;
}
</style>
</head>

<body>

<!-- NAV -->
<nav class="navbar">
<div class="brand">StyleVault</div>

<div>
<a href="HOMEE.php" style="color:#ccc;margin:10px">Home</a>
<a href="about.php" style="color:#ccc;margin:10px">About</a>
<a href="contact.php" style="color:#ccc;margin:10px">Contact</a>
<a href="cart.php" style="color:#ccc;margin:10px">Cart</a>
<a href="feedback.php" style="color:#e8c47c;margin:10px">Feedback</a>
</div>
</nav>

<div class="container">

<h2>Customer Feedback</h2>

<!-- SUCCESS MESSAGE -->
<?php if($msg): ?>
<p class="success"><?= $msg ?></p>
<?php endif; ?>

<!-- FEEDBACK FORM -->
<form method="POST">
<input type="text" name="name" placeholder="Your Name" required>
<textarea name="message" placeholder="Write your feedback..." required></textarea>

<button name="send">Submit Feedback</button>
</form>

<hr>

<h3>What others say 💬</h3>

<!-- SHOW FEEDBACK -->
<?php if(!empty($_SESSION['feedbacks'])): ?>
<?php foreach(array_reverse($_SESSION['feedbacks']) as $f): ?>

<div class="feedback">
<b><?= htmlspecialchars($f['name']) ?></b><br>
<?= htmlspecialchars($f['message']) ?>
</div>

<?php endforeach; ?>

<?php else: ?>
<p>No feedback yet 😢</p>
<?php endif; ?>

</div>

</body>
</html>