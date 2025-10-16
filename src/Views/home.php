<?php
$title = 'Home - ShopEase';
// Don't include header here as it's already included by ViewService
?>

<div class="hero-section">
    <div class="hero-content">
        <h1>Welcome to ShopEase</h1>
        <p>Discover the ultimate shopping experience at ShopEase. We offer a wide range of fashionable, quality products at competitive prices, with exceptional customer service. Experience the difference today!</p>
        <a href="/products" class="btn btn-large">Shop Now</a>
    </div>
</div>

<div class="container">
    <section class="featured-products">
        <h2>Featured Products</h2>
        <div class="product-grid">
            <?php if (!empty($featuredProducts)) : ?>
                <?php foreach ($featuredProducts as $product) : ?>
                    <div class="product-card">
                        <div class="product-image">
                            <img src="<?= htmlspecialchars($product['ProductImage'] ?? '/assets/images/placeholder.jpg') ?>" alt="<?= htmlspecialchars($product['ProductName'] ?? 'Product') ?>">
                        </div>
                        <div class="product-info">
                            <h3><?= htmlspecialchars($product['ProductName'] ?? 'Product Name') ?></h3>
                            <p class="product-price">$<?= number_format($product['ProductPrice'] ?? 0, 2) ?></p>
                            <a href="/product/<?= $product['ProductID'] ?? 0 ?>" class="btn">View Details</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <p>No featured products available at the moment.</p>
            <?php endif; ?>
        </div>
    </section>
    
    <section class="categories">
        <h2>Shop by Category</h2>
        <div class="category-grid">
            <?php if (!empty($categories)) : ?>
                <?php foreach ($categories as $category) : ?>
                    <div class="category-card">
                        <a href="/category/<?= $category['CategoryID'] ?? 0 ?>">
                            <h3><?= htmlspecialchars($category['CategoryName'] ?? 'Category') ?></h3>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <p>No categories available at the moment.</p>
            <?php endif; ?>
        </div>
    </section>
    
    <section class="about-section">
        <h2>About ShopEase</h2>
                <p>ShopEase: Simplifying Online Shopping Experiences with Quality Products, Affordable Prices, and Exceptional Customer Service. Experience the Difference Today!</p>
        <a href="/about" class="btn">Learn More</a>
    </section>
</div>


<style>
    /* Base styles - Inspired by Myntra's clean, modern sans-serif typography */
    body {
        font-family: 'Whitney', 'Arial', sans-serif; /* Myntra uses Whitney-like fonts */
        line-height: 1.6;
        color: #282828; /* Dark gray for text, similar to Myntra's neutral tones */
        background-color: #fff; /* White background for clean look */
    }

    /* Hero Section - Myntra-inspired with vibrant overlay, centered content, and fashion imagery */
    .hero-section {
        background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url('https://static.vecteezy.com/system/resources/thumbnails/026/481/463/small_2x/friends-with-shopping-bags-in-shopping-mall-background-with-empty-space-for-textrealism-photo.jpg');
        background-size: cover;
        background-position: center;
        color: #ffffff;
        text-align: center;
        padding: 120px 20px; /* Increased padding for a more prominent hero */
        margin-bottom: 50px;
        position: relative;
        overflow: hidden;
    }

    .hero-content h1 {
        font-size: 3em; /* Larger for impact, like Myntra's bold headlines */
        margin-bottom: 20px;
        font-weight: 600; /* Semi-bold, matching Myntra's typography */
        letter-spacing: 1px;
    }

    .hero-content p {
        font-size: 1.4em;
        margin-bottom: 40px;
        font-weight: 300; /* Lighter weight for subtitles */
    }

    /* Buttons - Myntra's vibrant pink/orange scheme with rounded corners and hover effects */
    .btn-large {
        padding: 14px 35px;
        font-size: 1.2em;
        background-color: #f41cb2; /* Myntra's primary pink */
        color: #ffffff;
        border: none;
        border-radius: 4px; /* Slightly rounded, like Myntra buttons */
        transition: background-color 0.3s ease, transform 0.2s;
        cursor: pointer;
    }

    .btn-large:hover {
        background-color: #d9199e; /* Darker pink on hover */
        transform: translateY(-2px); /* Subtle lift effect */
    }

    .btn {
        padding: 10px 25px;
        font-size: 1em;
        background-color: #ff912e; /* Myntra's orange accent */
        color: #ffffff;
        border: none;
        border-radius: 4px;
        transition: background-color 0.3s ease, transform 0.2s;
        cursor: pointer;
    }

    .btn:hover {
        background-color: #f25511; /* Darker orange on hover */
        transform: translateY(-2px);
    }

    /* Sections - Centered headings with underlines or dividers, Myntra-style */
    section {
        margin-bottom: 50px;
        padding: 0 20px;
    }

    h2 {
        text-align: center;
        margin-bottom: 40px;
        color: #282828;
        font-size: 2em;
        font-weight: 500;
        position: relative;
    }

    h2::after {
        content: '';
        display: block;
        width: 50px;
        height: 2px;
        background-color: #f41cb2; /* Pink underline for section headers */
        margin: 10px auto 0;
    }

    /* Grids - Responsive grid for products/categories, mimicking Myntra's layout */
    .product-grid, .category-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); /* Slightly wider cards for fashion items */
        gap: 25px;
    }

    /* Product Cards - Clean, hover zoom, with Myntra-like shadows and price highlights */
    .product-card {
        border: 1px solid #f0f0f0; /* Light gray border */
        border-radius: 8px; /* More rounded for modern feel */
        overflow: hidden;
        transition: box-shadow 0.3s ease, transform 0.3s ease;
        background-color: #fff;
    }

    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.08); /* Softer shadow on hover */
    }

    .product-image {
        height: 250px; /* Taller for fashion product images */
        overflow: hidden;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .product-card:hover .product-image img {
        transform: scale(1.08); /* Smoother zoom */
    }

    .product-info {
        padding: 20px;
    }

    .product-info h3 {
        margin: 0 0 12px;
        font-size: 1.2em;
        color: #282828;
        font-weight: 500;
    }

    .product-price {
        color: #f41cb2; /* Pink for prices, like Myntra's discount highlights */
        font-weight: 600;
        font-size: 1.1em;
        margin-bottom: 15px;
    }

    /* Category Cards - Simple, hover background change */
    .category-card {
    background-color: #F5F5F5; /* Light gray background for clarity */
    border-radius: 8px;        /* Rounded corners for modern look */
    padding: 30px 20px;        /* Adequate padding for better spacing */
    text-align: center;
    transition: background-color 0.3s ease, color 0.3s ease;
    color: #333333;            /* Dark text for strong visibility */
    font-weight: 600;          /* Semi-bold for category names */
    box-shadow: 0 2px 8px rgba(0,0,0,0.05); /* Subtle elevation */
}

.category-card:hover {
    background-color: #eaeaea; /* Slightly darker on hover */
    color: #f41cb2;            /* Myntra pink on hover */
}

.category-card a {
    text-decoration: none;
    color: inherit;            /* Inherit color for accessibility */
    font-size: 1.15em;
    display: block;
}

.category-card h3 {
    margin: 0;
    color: inherit;
}


    /* About Section - Centered, with max-width for readability */
   .about-section {
    background: #232138;           /* Deep Myntra-style navy block */
    color: #fff;                   /* White text for strong contrast */
    border-radius: 8px;
    margin: 40px auto;
    padding: 50px 30px 40px 30px;
    max-width: 900px;
    min-width: 320px;
    display: flex;
    flex-direction: column;
    align-items: center;           /* Center all child elements */
    justify-content: center;
    box-shadow: 0 8px 24px rgba(36,36,44,0.05);
    text-align: center;            /* Center text lines */
}

.about-section h2 {
    color: #fff;
    font-size: 2.3em;
    font-weight: 700;
    margin-bottom: 14px;
    letter-spacing: 1px;
    position: relative;
}

.about-section h2::after {
    content: '';
    display: block;
    width: 60px;
    height: 2.5px;
    background: #f41cb2;          /* Myntra pink underline */
    margin: 16px auto 0;
    border-radius: 2px;
}

.about-section p {
    color: #d7d7dd;
    font-size: 1.15em;
    margin: 20px 0 30px 0;
    max-width: 700px;
}

.about-section .btn-large {
    display: block;
    margin: 0 auto;
}

</style>

