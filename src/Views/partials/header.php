<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title><?= $title ?? 'ShopEase' ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    
    <!-- Custom styles after Bootstrap -->
    <link rel='stylesheet' href='/assets/css/styles.css'>
    
  <style>


/* Reset and Base */
body {
    font-family: 'Helvetica Neue', Arial, sans-serif;
    margin: 0;
    padding: 0;
    color: #282828;
    background-color: #fff;
}

a, button {
    font-family: inherit;
}

/* Header Container */
.header {
    background-color: #fff;
    padding: 15px 30px;
    box-shadow: 0 1px 8px rgba(0,0,0,0.05);
    position: sticky;
    top: 0;
    z-index: 1000;
}

/* Navbar flex layout */
.navbar {
    max-width: 1280px;
    margin: auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

/* Logo section */
.navbar-brand {
    display: flex;
    align-items: center;
    font-weight: 700;
    font-size: 24px;
    color: black;
    cursor: pointer;
    flex-shrink: 0;
}

.navbar-brand img {
    width: 110px;
    height: auto;
}

/* Navigation Menu Links */
.nav-menu {
    list-style: none;
    display: flex;
    gap: 25px;
    margin: 0;
    padding: 0;
    font-weight: 700;
}

.nav-menu li {
    position: relative;
}

.nav-menu a {
    text-decoration: none;
    color: #282828;
    padding: 10px 12px;
    font-size: 14px;
    text-transform: uppercase;
    transition: color 0.25s ease;
    white-space: nowrap;
}

/* Highlight of underline pink and black text on hover/active, just like Myntra */
.nav-menu a:hover,
.nav-menu a.active {
    color: black;
    border-bottom: 3px solid #f41cb2;
}

/* Search Bar */
.search-container {
    flex-grow: 1;
    max-width: 400px;
    margin-left: 40px;
    position: relative;
}

.search-input {
    width: 100%;
    padding: 10px 40px 10px 15px;
    border: 1px solid #dadada;
    border-radius: 30px;
    font-size: 14px;
    color: #666;
    outline: none;
    transition: border-color 0.3s ease;
}

.search-input::placeholder {
    color: #bbb;
}

.search-input:focus {
    border-color: #f41cb2;
    box-shadow: 0 0 5px rgba(244, 28, 178, 0.5);
}

.search-button {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #f41cb2;
    cursor: pointer;
    font-size: 18px;
}

.search-button:hover {
    color: #d117a0;
}

/* User Action Buttons */
.navbar-right {
    display: flex;
    align-items: center;
    gap: 24px;
    margin-left: 30px;
}

.navbar-right a {
    display: flex;
    flex-direction: column;
    align-items: center;
    font-weight: 600;
    font-size: 14px;
    color: #444;
    text-decoration: none;
    white-space: nowrap;
    transition: color 0.3s ease;
}

.navbar-right a:hover {
    color: #f41cb2;
}


.navbar-right a svg {
    width: 20px;
    height: 20px;
    margin-bottom: 4px;
    fill: currentColor;
}

/* Cart Icon with badge */
.cart-icon {
    position: relative;
}

.cart-count {
    position: absolute;
    top: -8px;
    right: -10px;
    background-color: #f41cb2;
    color: white;
    font-size: 12px;
    border-radius: 50%;
    width: 18px;
    height: 18px;
    display: flex;
    justify-content: center;
    align-items: center;
}

@media (max-width: 991px) {
    .navbar {
        flex-wrap: wrap;
        justify-content: center;
        gap: 15px;
    }
    .search-container {
        order: 3;
        width: 100%;
        max-width: 100%;
        margin: 10px 0;
    }
    .navbar-right {
        order: 4;
        width: 100%;
        justify-content: center;
        gap: 18px;
        margin-left: 0;
        margin-bottom: 10px;
    }
    .nav-menu {
        order: 2;
        width: 100%;
        justify-content: center;
        flex-wrap: wrap;
    }
    .nav-menu li {
        margin: 0 5px;
    }
}

@media (max-width: 576px) {
    .nav-menu {
        flex-wrap: wrap;
        gap: 10px;
    }
    .navbar-right a {
        font-size: 10px;
    }
    .navbar-right a svg {
        width: 16px;
        height: 16px;
    }
}
.menu-toggle {
    display: none;
}

@media (max-width: 991px) {
    .menu-toggle {
        display: flex;
    }
}

:focus:not(:focus-visible) {
    outline: none;
}

    </style>

</head>
<body>
    
    <header class="header">
        <div class="navbar">
            <div class="navbar-brand">
                <a href="/" style="color: hotpink;">ShopEase</a>
            </div>
            
            <button class="menu-toggle" id="menu-toggle">
                <i class="fas fa-bars"></i>
            </button>
            
            <div class="search-container">
                <form action="/search" method="get" id="search-form">
                    <input type="text" name="q" class="search-input" placeholder="Search products..." minlength="3" id="search-input" value="<?= htmlspecialchars($query ?? '') ?>">
                    <button type="submit" class="search-button">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
                <div class="search-suggestions" id="search-suggestions"></div>
            </div>
            
            <div class="navbar-right">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <div class="d-flex align-items-center">
                        <span class="user-greeting me-3">Hello, <?= htmlspecialchars($_SESSION['user_name']) ?></span>
                        <a href="/account" class="me-3">My Account</a>
                        <a href="/logout" class="me-3">Logout</a>
                        <a href="/cart" class="cart-icon">
                            <i class="fa fa-shopping-cart"></i>
                            <span class="cart-count" id="cart-count">0</span>
                        </a>
                    </div>
                <?php else: ?>
                    <div class="d-flex align-items-center">
                        <a href="/login" class="me-3">Login</a>
                        <a href="/register" class="me-3">Register</a>
                        
                    </div>
                <?php endif; ?>
            </div>
            
            <ul class="nav-menu" id="nav-menu">
                <li><a href="/">Home</a></li>
                <li><a href="/products">Products</a></li>
                <li><a href="/categories">Categories</a></li>
                <li><a href="/about">About Us</a></li>
                <li><a href="/contact">Contact</a></li>
                <?php if (!isset($_SESSION['user_id'])): ?>
                <li>
                    <a href="/cart" class="cart-icon">
                            <i class="fa fa-shopping-cart"></i>
                            <span class="cart-count" id="cart-count">0</span>
                        </a>
                        
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </header>

    
    <div class="container">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success']) ?></div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['error']) ?></div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
    </div>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Mobile menu toggle
        const menuToggle = document.getElementById('menu-toggle');
        const navMenu = document.getElementById('nav-menu');
        
        if (menuToggle) {
            menuToggle.addEventListener('click', function() {
                navMenu.classList.toggle('active');
            });
        }
        
        const searchInput = document.getElementById('search-input');
        const searchForm = document.querySelector('.search-container form');
        const suggestionsContainer = document.getElementById('search-suggestions');
        
        if (searchInput) {
            // Add form ID and prevent submission if query is too short
            searchForm.id = 'search-form';
            searchForm.addEventListener('submit', function(e) {
                if (searchInput.value.trim().length < 3) {
                    e.preventDefault();
                    alert('Please enter at least 3 characters to search');
                }
            });
            
            // Debounce function to limit API calls
            function debounce(func, wait) {
                let timeout;
                return function(...args) {
                    clearTimeout(timeout);
                    timeout = setTimeout(() => func.apply(this, args), wait);
                };
            }
            
            // Function to fetch and display suggestions
            const fetchSuggestions = debounce(function(query) {
                console.log("Searching for:", query);
                
                if (query.length >= 3) {
                    // Show loading indicator
                    suggestionsContainer.innerHTML = '<div class="suggestion-item">Loading suggestions...</div>';
                    suggestionsContainer.style.display = 'block';
                    
                    fetch(`/api/search-suggestions?q=${encodeURIComponent(query)}`)
                        .then(response => {
                            console.log("Response status:", response.status);
                            if (!response.ok) {
                                throw new Error(`HTTP error! Status: ${response.status}`);
                            }
                            return response.json();
                        })
                        .then(data => {
                            console.log("Suggestions data:", data);
                            suggestionsContainer.innerHTML = '';
                            
                            if (data && data.length > 0) {
                                data.forEach(item => {
                                    const div = document.createElement('div');
                                    div.className = 'suggestion-item';
                                    div.dataset.id = item.id;
                                    
                                    // Create HTML structure for suggestion item
                                    div.textContent = item.name;
                                    
                                    div.addEventListener('click', function() {
                                        searchInput.value = item.name;
                                        suggestionsContainer.style.display = 'none';
                                        window.location.href = `/product/${item.id}`;
                                    });
                                    
                                    suggestionsContainer.appendChild(div);
                                });
                                
                                suggestionsContainer.style.display = 'block';
                            } else {
                                suggestionsContainer.innerHTML = '<div class="suggestion-item">No products found</div>';
                                suggestionsContainer.style.display = 'block';
                            }
                        })
                        .catch(error => {
                            console.error('Error fetching suggestions:', error);
                            suggestionsContainer.innerHTML = '<div class="suggestion-item">Error loading suggestions. Try again later.</div>';
                            suggestionsContainer.style.display = 'block';
                        });
                } else {
                    suggestionsContainer.style.display = 'none';
                }
            }, 300); // 300ms debounce
            
            // Listen for input changes
            searchInput.addEventListener('input', function() {
                const query = this.value.trim();
                fetchSuggestions(query);
            });
            
            // Hide suggestions when clicking outside
            document.addEventListener('click', function(event) {
                if (!searchInput.contains(event.target) && !suggestionsContainer.contains(event.target)) {
                    suggestionsContainer.style.display = 'none';
                }
            });
        }

        // Update cart count on page load
        const cartCountElement = document.getElementById('cart-count');
    
    // Only try to fetch cart count if the user is logged in
    <?php if (isset($_SESSION['user_id'])): ?>
    fetch('/cart/count')
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! Status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data && data.count !== undefined) {
                cartCountElement.textContent = data.count;
                
                // Show/hide the count badge based on count
                if (data.count > 0) {
                    cartCountElement.style.display = 'flex';
                } else {
                    cartCountElement.style.display = 'none';
                }
            }
        })
        .catch(error => {
            console.error('Error fetching cart count:', error);
            // Don't show error to user, just hide the count
            cartCountElement.style.display = 'none';
        });
    <?php else: ?>
    // Hide cart count for logged out users
    cartCountElement.style.display = 'none';
    <?php endif; ?>
    });
    </script>
</body>
</html>