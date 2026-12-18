<?php include "db.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Women's Clothing Store</title>
</head>
<body>

<h1>Women's Clothing Store 👗</h1>

<!-- 🔍 Search -->
<form method="GET">
    <input type="text" name="search" placeholder="Search clothes...">
    <button type="submit">Search</button>
</form>

<br>

<!-- ➕ Add Product -->
<a href="add.php">➕ Add Product</a>

<hr>

<div style="display:flex; flex-wrap:wrap; gap:20px;">

<?php
$search = isset($_GET['search']) ? $_GET['search'] : "";

$sql = "SELECT * FROM products WHERE name LIKE '%$search%'";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()) {
?>
    <div style="border:1px solid #ccc; padding:10px; width:200px; text-align:center">

        <img src="images/<?php echo $row['image']; ?>" width="150" height="180"><br><br>

        <h3><?php echo $row['name']; ?></h3>
        <p>₹<?php echo $row['price']; ?></p>
        <p><?php echo $row['category']; ?></p>

        <a href="delete.php?id=<?php echo $row['id']; ?>">❌ Delete</a>
    </div>
<?php
}
?>

</div>

</body>
</html>