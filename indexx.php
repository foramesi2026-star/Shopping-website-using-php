<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Online Shopping</title>

<!-- INTERNAL CSS goes here -->
<style>
/* Paste all CSS here */
* {
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', sans-serif;
    box-sizing: border-box;
}

.navbar {
    display: flex;
    justify-content: space-between;
    padding: 20px 50px;
}

.navbar ul {
    display: flex;
    list-style: none;
    gap: 30px;
    color: #9b8bbf;
}

.logo {
    color: #6c63ff;
}

.hero {
    display: flex;
    height: 90vh;
    align-items: center;
    justify-content: space-between;
    padding: 0 60px;

    /* BACKGROUND COLOR + IMAGE */
    background-color: #e9e7f5; /* same as your current */
    background-image: url('your-image.png'); /* your image name */
    
    background-repeat: no-repeat;
    background-position: right center; /* image on right */
    background-size: 400px; /* adjust size */
}

.left h1 {
    font-size: 60px;
    color: #6c63ff;
}

.left h2 {
    font-size: 50px;
    color: #c4b5fd;
}

.left p {
    margin: 20px 0;
}

.buttons {
    display: flex;
    gap: 15px;
}

.submit {
    background: #6c63ff;
    color: white;
    padding: 10px 25px;
    border: none;
    border-radius: 8px;
}

.cancel {
    background: #e9d5ff;
    padding: 10px 25px;
    border: none;
    border-radius: 8px;
}

.right img {
    width: 400px;
}
</style>

</head>

<body>

<!-- NAVBAR (top menu) -->
<nav class="navbar">
    <h2 class="logo">Shop</h2>
    <ul>
        <li>HOME</li>
        <li><a href="about.php">ABOUT</a></li>
        <li><a href="feedback.php">feedback</a></li>
        <li><a href="contact.php">CONTACT</a></li>
    </ul>
</nav>

<!-- MAIN SECTION -->
<section class="hero">

    <!-- LEFT SIDE TEXT -->
    <div class="left">
        <h1>ONLINE</h1>
        <h2>SHOPPING.</h2>
        <p>Buy your favorite products easily.</p>

        <!-- BUTTON -->
        <div class="buttons">
            <!-- THIS LINKS TO NEXT PAGE -->
            <a href="HOMEE.php">
                <button class="submit">Shop now</button>
            </a>
            <button class="cancel">Cancel</button>
        </div>
    </div>

    

</section>

</body>
</html>