<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome for icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">

    <link rel="stylesheet" href="css/aboutus.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

    <style>.brand-text{font-weight:800;font-size:1.4rem;color:#3b2a00;letter-spacing:.5px}</style>
</head>
<body>
    <div class="bg">
        
    </div>

    <div class="page-hero">
        <div class="navbar-container">
            <nav class="navbar navbar-expand-lg">
                <div class="container-fluid">
                
                    <a class="navbar-brand" href="index.php">
                        <span class="brand-text">WebStaurant</span>
                    </a>
                    <div class="dropdown"> 
                        <button type="button" class="btn btn-basic dropdown-toggle" data-bs-toggle="dropdown">
                          Menu
                        </button>
                        <div class="dropdown-menu" style="min-width: 10vh;">
                          <a class="dropdown-item" href="index.php">Home</a>
                          <a class="dropdown-item" href="aboutus.php">About Us</a>
                        </div>
                    </div>
    
                    <div class="dropdown_phone">
                        <button type="button" class="btn btn-basic" data-bs-toggle="dropdown">
                          <i class="fas fa-bars"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end"  style="min-width: 10vh;">
                          <a class="dropdown-item" href="index.php">Home</a>
                          <a class="dropdown-item" href="aboutus.php">About Us</a>
                        </div>
                    </div>
                </div>
            </nav>
        </div>

        <div class="titlecontainer">
            <h2>ABOUT US</h2>
        </div>
    </div>

    <div class="informationsection">
        <a>
            <div class="restaurantstyle">
                <div class="informationcard">
                    <h5>WHAT WE DO</h5>
                    <p>We gather information about local restaurants, their menus, prices, and any special deals they offer so you don’t have to. Whether you’re craving a specific dish, want to check out a new spot, or need to know the best options in your area, we make restaurant discovery simple. Just search, browse, and make an informed decision!</p>
                </div>
            </div>
        </a>
      
        <a>
            <div class="restaurantstyle">
                <div class="informationcard">
                    <h5>OUR PROMISE</h5>
                    <p>We are committed to helping you make better dining decisions by providing accurate, detailed, and timely restaurant information. Our platform is designed to save you time and help you discover the best places to eat.</p>
                </div>
            </div>
        </a>

        
        <a>
            <div class="restaurantstyle">
                <div class="informationcard">
                    <h5>JOIN US</h5>
                    <p>Looking for a new restaurant or want to explore menus and prices? We’re here to make it easy! Start your search today and discover your next great meal with just a few clicks.</p>
                </div>
            </div>
        </a>

    </div>

    
    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>

</body>
</html>