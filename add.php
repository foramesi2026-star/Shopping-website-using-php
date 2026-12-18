// Add products from admin panel and it adds directly to main website instead of doing it manually

<?php include "db.php"; ?> //connects to db.php where mysqli_connect is present

<h2>Add Product</h2>

<form method="POST">
    Name: <input type="text" name="name"><br><br>
    Price: <input type="number" name="price"><br><br>
    Image Name: <input type="text" name="image"><br><br>
    Category: <input type="text" name="category" placeholder="Top / Jeans / Bag"><br><br>
    Description: <textarea name="desc"></textarea><br><br>

    <button type="submit">Add Product</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $image = $_POST['image'];
    $category = $_POST['category'];
    $desc = $_POST['desc'];

    $sql = "INSERT INTO products (name, price, image, category, description)
            VALUES ('$name', '$price', '$image', '$category', '$desc')";

    if ($conn->query($sql)) {
        echo "✅ Product added!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>