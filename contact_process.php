<?php
$status = null;
$name = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    // ===== GET DATA SAFELY =====
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $message = htmlspecialchars(trim($_POST['message']));

    // ===== VALIDATION =====
    if(empty($name) || empty($email) || empty($message)){
        $status = "empty";
    }
    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $status = "invalid";
    }
    else{

        $to = "dollymotwani21@gmail.com";
        $subject = "New Contact Form Message";

        $body = "New Contact Message:\n\n";
        $body .= "Name: $name\n";
        $body .= "Email: $email\n\n";
        $body .= "Message:\n$message";

        // ===== CORRECT HEADERS =====
        $headers = "From: dollymotwani21@gmail.com\r\n"; // your email
        $headers .= "Reply-To: $email\r\n";              // user email
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

        // ===== SEND MAIL =====
        if(mail($to, $subject, $body, $headers)){
            $status = "success";
        } else {
            $status = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Message Status</title>
    <style>
        body{
            margin:0;
            padding:0;
            font-family: Arial, sans-serif;
            background:#f5f5f5;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }

        .box{
            background:white;
            padding:40px;
            border-radius:12px;
            text-align:center;
            width:350px;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
        }

        .success{ color:#2e7d32; font-size:22px; font-weight:bold; }
        .error{ color:#c62828; font-size:22px; font-weight:bold; }
        .warning{ color:#ef6c00; font-size:20px; font-weight:bold; }

        .btn{
            margin-top:20px;
            display:inline-block;
            padding:10px 20px;
            background:#333;
            color:white;
            text-decoration:none;
            border-radius:6px;
        }

        .btn:hover{ background:#000; }

        .icon{ font-size:45px; margin-bottom:10px; }
        p{ color:#555; }
    </style>
</head>

<body>

<div class="box">

<?php if($status == "success"){ ?>
    <div class="icon">✅</div>
    <div class="success">Message Sent Successfully</div>
    <p>Thank you, <b><?php echo $name; ?></b>. We’ll contact you soon.</p>

<?php } elseif($status == "empty"){ ?>
    <div class="icon">⚠️</div>
    <div class="warning">All fields are required</div>

<?php } elseif($status == "invalid"){ ?>
    <div class="icon">⚠️</div>
    <div class="warning">Invalid Email Address</div>

<?php } else { ?>
    <div class="icon">❎</div>
    <div class="error">Message Not Sent</div>
    <p>Server error. Please try again later.</p>
<?php } ?>

<a href="contact.php" class="btn">Go Back</a>

</div>

</body>
</html>