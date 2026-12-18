<!DOCTYPE html>
<html lang="en">            // in english
<head>
    <meta charset="UTF-8">    //allows special characters
    <title>About Us</title>

    <style>  //CSS
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #f8f9fa, #e9ecef);
        }

        .container {
            width: 70%;
            margin: 60px auto;
            background: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
        }

        h1 {
            color: #222;
            margin-bottom: 20px;
        }

        .line {
            width: 60px;
            height: 3px;
            background: #ff6b6b;
            margin: 10px auto 30px;
            border-radius: 5px;
        }

        p {
            font-size: 18px;
            color: #555;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .highlight {
            color: #ff6b6b;
            font-weight: bold;
        }

        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: #ff6b6b;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            transition: 0.3s;
        }

        .btn:hover {
            background: #e55050;
        }
    </style>
</head>



<body>

<div class="container">   //places everything in center
    <h1>About Us</h1>
    <div class="line"></div>

    <p>
       Welcome to our store, where style meets comfort and confidence. We are dedicated to bringing you the latest trends in women’s fashion, carefully curated to suit every mood, occasion, and personality.
    </p>

    <p>
        Our collection is designed to celebrate individuality and elegance. From everyday wear to special outfits, we aim to offer clothing that makes you feel beautiful, confident, and truly yourself.    </p>

    <p>
       We believe that fashion is not just about clothes—it’s about expressing who you are. That’s why we focus on quality, comfort, and timeless designs that you’ll love to wear again and again.
    </p>

    <p>
        Thank you for choosing us to be a part of your style journey.
    </p>

    <a href="contact.php" class="btn">CONTACT US </a>
    <a href="HOMEE.php" class="btn">BACK TO HOME PAGE</a>
</div>

</body>
</html>