<?php
include "db.php";

$sql = "INSERT INTO products (name, price, image, category_id, description) VALUES
('Floral Top', 799, 'top1.jpg', 1, 'Cute floral top'),
('Evening Dress', 1999, 'dress1.jpg', 2, 'Party wear dress'),
('Skinny Jeans', 1299, 'jeans1.jpg', 3, 'Stretchable jeans'),
('Kurti Set', 1499, 'kurti1.jpg', 4, 'Ethnic wear set')";

if ($conn->query($sql)) {
    echo "Products inserted with images successfully!";
} else {
    echo "Error: " . $conn->error;
}
?>