<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Contact Us</title>

<style>
body{
    font-family:'Segoe UI',sans-serif;
    margin:0;
    background:#f5f5f5;
}

.container{
    width:70%;
    margin:40px auto;
    background:#fff;
    padding:30px;
    border-radius:10px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

h1{
    text-align:center;
    margin-bottom:20px;
}

label{
    display:block;
    margin-top:15px;
    font-weight:500;
}

input, textarea, select{
    width:100%;
    padding:10px;
    margin-top:5px;
    border:1px solid #ccc;
    border-radius:5px;
}

textarea{
    height:100px;
}

button{
    margin-top:20px;
    padding:10px 20px;
    background:#111;
    color:#fff;
    border:none;
    border-radius:5px;
    cursor:pointer;
}

button:hover{
    background:#333;
}

.section{
    margin-top:40px;
}

.terms{
    background:#fafafa;
    padding:20px;
    border-radius:8px;
    font-size:14px;
    color:#555;
}
</style>
</head>

<body>

<div class="container">

<h1>Contact Us</h1>

<form action="contact_process.php" method="POST">

<label>Your Name</label>
<input type="text" name="name" required>

<label>Email</label>
<input type="email" name="email" required>

<label>Type of Request</label>
<select name="type" required>
    <option value="">Select</option>
    <option>Complaint</option>
    <option>Return</option>
    <option>Exchange</option>
</select>

<label>Reason (for Return/Exchange)</label>
<select name="reason">
    <option value="">Select Reason</option>
    <option>Size Issue</option>
    <option>Product Damaged</option>
    <option>Did Not Like Product</option>
    <option>Wrong Item Received</option>
</select>

<label>Your Message</label>
<textarea name="message" placeholder="Write your issue here..." required></textarea>

<button type="submit">Submit</button>

</form>

<!-- TERMS -->
<div class="section">
<h2>Terms & Conditions</h2>

<div class="terms">
<p>
• Products can be returned or exchanged within <b>7 days</b> of delivery.
</p>

<p>
• Items must be unused, unwashed, and in original condition with tags.
</p>

<p>
• Return or exchange requests must include a valid reason.
</p>

<p>
• Refunds will be processed after product inspection.
</p>

<p>
• Delivery charges are non-refundable.
</p>

<p>
• For any issues, feel free to contact us through this page.
</p>

</div>
</div>
<a href="HOMEE.php" class="btn">BACK TO HOME PAGE</a>
</div>

</body>
</html>