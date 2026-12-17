<?php

require 'db.php';
// Get the selected restaurant from the URL query string
$restaurantName = isset($_GET['restaurant']) ? $_GET['restaurant'] : '';

// Build the SQL query
$sql = "SELECT * FROM menu_items WHERE restaurant_name LIKE ?";
$stmt = $conn->prepare($sql);
$restaurantNameLike = "%$restaurantName%";  // Add '%' for partial matching
$stmt->bind_param('s', $restaurantNameLike);
$stmt->execute();

$result = $stmt->get_result();
$menuItems = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $menuItems[] = $row;
    }
}

// Close connection
$stmt->close();
$conn->close();

// Check if there are any menu items to display
if (count($menuItems) > 0) {
    foreach ($menuItems as $item) {
        echo '<div class="restaurant-card">';
        echo '<img src="' . htmlspecialchars($item['image_url']) . '" alt="' . htmlspecialchars($item['item_name']) . '">';
        echo '<div class="restaurant-card-body">';
        echo '<div class="restaurant-name">' . htmlspecialchars($item['item_name']) . '</div>';
        echo '<div class="restaurant-description">A delicious option from ' . htmlspecialchars($item['restaurant_name']) . '.</div>';
        echo '<p class="mt-2 fw-bold text-success">₱' . number_format($item['price'], 2) . '</p>';
        echo '</div>';
        echo '</div>';
    }
} else {
    echo '<p class="text-muted text-center w-100 py-5">No menu items yet for this restaurant. Check back soon!</p>';
}
?>
