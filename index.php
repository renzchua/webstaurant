<?php
require 'db.php';
  // Fetch menu items from database
  $sql = "SELECT * FROM menu_items";
  $result = $conn->query($sql);

  // Store the menu items in an array
  $menuItems = [];
  if ($result && $result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
          $menuItems[] = $row;
      }
  } else {
      $menuItems = [];  // Ensure it's an empty array if no results
  }

  // Close connection
  $conn->close();
?>

<!-- index.php -->
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>WebStaurant</title>

        <!-- Bootstrap 5 CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

        <!-- FontAwesome for icons -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">

        <!-- JQuery for AJAX -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

        <style>
            /* GENERAL STYLES */
            .brand-text {
                font-weight: 800;
                font-size: 1.4rem;
                color: #3b2a00;
                letter-spacing: .5px;
            }
            .logo-placeholder {
                width: 50px;
                height: 50px;
                background-color: gray;
                border-radius: 1px;
            }
            .logo-placeholder img {
                width: 100%;
                height: 100%;
            }

            .navbar {
                padding: 20px;
                background-color: rgba(255, 217, 0, 0.404);
            }

            .page-hero {
                background-image: url('css/images/hero-bg.jpg');
                background-size: cover;
                background-position: center;
            }

            .search-container {
                padding: 15vh 5vw;
                color: white;
                text-align: center;
            }

            .search-container h2 {
                margin-bottom: 20px;
                font-size: 3rem;
                text-shadow:
                    -2px -2px 0 black,
                    2px -2px 0 black,
                    -2px 2px 0 black,
                    2px 2px 0 black;
            }

            .search-container .input-group {
                max-width: 600px;
                width: 90%;
                margin: 0 auto;
            }

            .restaurant-link {
                text-decoration: none;
                color: black;
                display: block;
            }

            /* RESTAURANT CARDS */
            .restaurant-section {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                gap: 20px;
                padding: 20px;
            }

            .restaurant-card {
                width: 300px;
                background-color: #fff;
                border-radius: 8px;
                overflow: hidden;
                border: 1px solid #ddd;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                transition: transform 0.2s;
                height: 100%;
            }

            .restaurant-card:hover {
                transform: scale(1.05);
            }

            .restaurant-card img {
                width: 100%;
                height: 200px;
                object-fit: cover;
            }

            .restaurant-card-body {
                padding: 10px;
                height: 250px;
            }

            .restaurant-name {
                font-weight: bold;
                color: #333;
                font-size: 1.2rem;
            }

            .restaurant-description {
                font-size: 0.9rem;
                color: #555;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
                display: -webkit-box;
                line-clamp: 3;
                -webkit-box-orient: vertical;
            }

            /* RESPONSIVE STYLES */

            /* SMALL PHONES */
            @media (max-width: 600px) {
                .logo-placeholder {
                    width: 20vh;
                    height: 20vh;
                }

                .search-container {
                    padding-top: 18vh;
                    padding-bottom: 20vh;
                }

                .search-container h2 {
                    font-size: 10vh;
                }

                .search-container .input-group input {
                    font-size: 10vh;
                }

                .navbar .dropdown {
                    display: none;
                }

                .search-container .input-group {
                    max-width: 100%;
                }
            }

            /* TABLETS & MEDIUM SCREENS */
            @media (min-width: 601px) and (max-width: 1024px) {
                .search-container {
                    padding-top: 18vh;
                    padding-bottom: 20vh;
                }

                .search-container h2 {
                    font-size: 10vh;
                }

                .navbar .dropdown {
                    display: none;
                }

                .restaurant-section {
                    max-width: 90vw;
                    margin: 0 auto;
                    padding: 10px;
                }

                .restaurant-card {
                    max-width: 300px;
                    min-width: 250px;
                }
            }

            /* DESKTOP & LARGE SCREENS */
            @media (min-width: 1025px) {
                .search-container {
                    padding-top: 18vh;
                    min-height: 60vh;
                }

                .search-container h2 {
                    font-size: 10vh;
                }

                .search-container .input-group input {
                    font-size: 2vh;
                }

                .navbar .dropdown_phone {
                    display: none;
                }
            }

        </style>
    </head>

    <body>
        <div class="page-hero">
            <!-- Navbar -->
            <nav class="navbar navbar-expand-lg">
                <div class="container-fluid">
                    <a class="navbar-brand" href="index.php">
                        <span class="brand-text">WebStaurant</span>
                    </a>

                    <!-- Dropdown for Large Screens -->
                    <div class="dropdown">
                        <button type="button" class="btn btn-basic dropdown-toggle" data-bs-toggle="dropdown">
                            Menu
                        </button>
                        <div class="dropdown-menu" style="min-width: 10vh;">
                            <a class="dropdown-item" href="aboutus.php">About Us</a>
                        </div>
                    </div>

                    <!-- Dropdown for Mobile -->
                    <div class="dropdown_phone">
                        <button type="button" class="btn btn-basic" data-bs-toggle="dropdown">
                            <i class="fas fa-bars"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end" style="min-width: 10vh;">
                            <a class="dropdown-item" href="aboutus.php">About Us</a>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Search Area Dropdown Mode -->
            <div class="search-container">
                <h2>WHERE TO EAT?</h2>
                <div class="dropdown" style="position: relative; ">
                    <button type="button" class="btn btn-basic dropdown-toggle" data-bs-toggle="dropdown" id="restaurantDropdownBtn" style="min-width: 250px; background-color: #d4d1d198;">
                        Restaurant
                    </button>
                    <ul class="dropdown-menu" style="min-width: 250px;">
                        <li><a class="dropdown-item" href="#" onclick="selectRestaurant('Jollibee')">Jollibee</a></li>
                        <li><a class="dropdown-item" href="#" onclick="selectRestaurant('Mang Inasal')">Mang Inasal</a></li>
                        <li><a class="dropdown-item" href="#" onclick="selectRestaurant('Chowking')">Chowking</a></li>
                        <li><a class="dropdown-item" href="#" onclick="selectRestaurant('McDonald\'s')">McDonald's</a></li>
                        <li><a class="dropdown-item" href="#" onclick="selectRestaurant('Greenwich')">Greenwich</a></li>
                        <li><a class="dropdown-item" href="#" onclick="selectRestaurant('KFC')">KFC</a></li>
                    </ul>

                    <button class="btn btn-basic" style="background-color: #d4d1d198;" title="Show all restaurants" onclick="showAll()">
                        <i class="fas fa-filter"></i>
                    </button>    
                </div>
            </div>
        </div>
        

        <div class="restaurant-section">
            <?php foreach ($menuItems as $item): ?>
                <div class="restaurant-card">
                    <img src="<?= htmlspecialchars($item['image_url']) ?>" alt="<?= htmlspecialchars($item['item_name']) ?>">
                    <div class="restaurant-card-body">
                        <div class="restaurant-name"><?= htmlspecialchars($item['item_name']) ?></div>
                        <div class="restaurant-description">A delicious option from <?= htmlspecialchars($item['restaurant_name']) ?>.</div>
                        <p class="mt-2 fw-bold text-success">₱<?= number_format($item['price'], 2) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    
        <script>
    function selectRestaurant(name) {
        document.getElementById('restaurantDropdownBtn').innerText = name;
        filterMenuItems(name);  // Call the filter function when a restaurant is selected
    }

    // Show every restaurant again (filter button)
    function showAll() {
        document.getElementById('restaurantDropdownBtn').innerText = 'Restaurant';
        filterMenuItems('');
    }

    // Function to filter menu items by restaurant name
    function filterMenuItems(restaurantName) {
        $.ajax({
            url: 'filter_menu.php',  // This PHP file will handle the filtering logic
            method: 'GET',
            data: { restaurant: restaurantName },  // Send the selected restaurant name
            success: function(response) {
                // Update the restaurant section with the filtered menu items
                $('.restaurant-section').html(response);
            }
        });
    }
</script>

    </body>

        
  <!-- Bootstrap JavaScript -->
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>

    </html>
