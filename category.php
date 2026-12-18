<?php include "db.php"; ?>

<?php
$category = $_GET['cat'];
?>

<h1><?php echo $category; ?> Collection</h1>

<a href="index.php">⬅ Back to Home</a>

<div style="display:flex; flex-wrap:wrap; gap:20px;">

<?php
$sql = "SELECT * FROM products WHERE category='$category'";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()) {
?>
    <div style="border:1px solid #ccc; padding:10px; width:200px; text-align:center">

        <img src="images/<?php echo $row['image']; ?>" width="150" height="180"><br>

        <h3><?php echo $row['name']; ?></h3>
        <p>₹<?php echo $row['price']; ?></p>

    </div>
<?php
}
?>

</div>