
<div class="container">
    <div class="back-to-categories">
        <a href="/categories">
            <i class="fas fa-arrow-left"></i> Back to Categories
        </a>
    </div>
    <div class="category-header">
        <?php if (!empty($category['CategoryImage'])): ?>
            <div class="category-banner" style="background-image: url('<?php echo $mediaService->getFileUrl($category['CategoryImage']); ?>')">
                <div class="category-overlay">
                    <h1><?php echo htmlspecialchars($category['CategoryName']); ?></h1>
                </div>
            </div>
        <?php else: ?>
            <h1 class="category-title"><?php echo htmlspecialchars($category['CategoryName']); ?></h1>
        <?php endif; ?>
        
        <?php if (!empty($category['CategoryDescription'])): ?>
            <div class="category-description">
                <p><?php echo htmlspecialchars($category['CategoryDescription']); ?></p>
            </div>
        <?php endif; ?>
    </div>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger">
            <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>
    
    <div class="product-grid">
        <?php if (!empty($products)): ?>
            <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <a href="/product/<?php echo $product['ProductID']; ?>">
                        <div class="product-image">
                            <?php if (!empty($product['ProductImage'])): ?>
                                <img src="<?php echo $mediaService->getFileUrl($product['ProductImage']); ?>" 
                                     alt="<?php echo htmlspecialchars($product['ProductName']); ?>">
                            <?php else: ?>
                                <img src="/assets/images/product-placeholder.jpg" 
                                     alt="<?php echo htmlspecialchars($product['ProductName']); ?>">
                            <?php endif; ?>
                        </div>
                        <div class="product-info">
                            <h3><?php echo htmlspecialchars($product['ProductName']); ?></h3>
                            <div class="product-price">
                                <?php if (!empty($product['ProductSalePrice'])): ?>
                                    <span class="original-price">$<?php echo number_format($product['ProductPrice'], 2); ?></span>
                                    <span class="sale-price">$<?php echo number_format($product['ProductSalePrice'], 2); ?></span>
                                <?php else: ?>
                                    <span>$<?php echo number_format($product['ProductPrice'], 2); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </a>
                    
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-products">
                <p>No products found in this category.</p>
            </div>
        <?php endif; ?>
    </div>
    
    <?php if ($totalPages > 1): ?>
        <div class="pagination">
            <?php if ($currentPage > 1): ?>
                <a href="/category/<?php echo $category['CategoryID']; ?>?page=<?php echo $currentPage - 1; ?>" class="page-link">&laquo; Previous</a>
            <?php endif; ?>
            
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="/category/<?php echo $category['CategoryID']; ?>?page=<?php echo $i; ?>" 
                   class="page-link <?php echo ($i == $currentPage) ? 'active' : ''; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
            
            <?php if ($currentPage < $totalPages): ?>
                <a href="/category/<?php echo $category['CategoryID']; ?>?page=<?php echo $currentPage + 1; ?>" class="page-link">Next &raquo;</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add to cart functionality
        const addToCartButtons = document.querySelectorAll('.add-to-cart');
        
        addToCartButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const productId = this.getAttribute('data-product-id');
                
                // Send AJAX request to add item to cart
                fetch('/cart/add', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: `product_id=${productId}&quantity=1`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update cart count in header if it exists
                        const cartCountElement = document.querySelector('.cart-count');
                        if (cartCountElement) {
                            cartCountElement.textContent = data.cartCount;
                        }
                        
                        alert('Product added to cart!');
                    } else {
                        alert(data.message || 'Failed to add product to cart');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred. Please try again.');
                });
            });
        });
    });
</script>


<style>
    /* Add your CSS styles here */

/* Myntra-inspired styles for category page */
.back-to-categories {
    margin-top: 30px;
    margin-bottom: 20px;
    text-align: left;
}

.back-to-categories a {
    display: inline-block;
    padding: 10px 15px;
    background-color: #FF3F6C;
    color: white;
    border-radius: 8px;
    text-decoration: none;
    font-size: 1rem;
    font-weight: 600;
    transition: background-color 0.3s;
}

.back-to-categories a:hover {
    background-color: #E5355F;
}

.back-to-categories a i {
    margin-right: 8px;
}
.container {
    background: transparent !important;
    padding: 0 30px;
    max-width: 1200px;
    margin: 0 auto;
}

.category-header {
    margin-bottom: 40px;
}
.category-banner {
    position: relative;
    width: 100%;
    height: 260px; /* Adjust this for your banner aspect ratio */
    background-size: cover; /* Change this to cover */
    background-position: center center;
    background-repeat: no-repeat; /* Add this to prevent image repeating */
    border-radius: 16px;
    overflow: hidden; /* Ensure image does not overflow */
}

.category-banner img {
    max-width: 100%;
    max-height: 100%;
    object-fit: cover; /* Change this to cover */
    transition: transform 0.4s ease;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%); /* Center the image */
}
.category-overlay {
    position: absolute;
    bottom: 0;
    width: 100%;
    
    padding: 20px 0;
    text-align: center;
    border-radius: 0 0 16px 16px;
}

.category-overlay h1 {
    margin: 0;
    font-family: 'Orbitron', sans-serif;
    font-size: 3rem;
    color: #fff;
    
}


.category-title {
    font-family: 'Whitney', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
    font-size: 5rem;
    text-align: center;
    color: #000000ff; /* Myntra primary text */
    margin-bottom: 40px;
}

.category-description {
    text-align: center;
    position: relative; /* Add this */
    padding: 20px; /* Add this */
}

.category-description p {
    font-family: 'Whitney', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
    font-size: 1.1rem;
    color: #000000ff; /* Myntra secondary text */
    max-width: 850px;
    margin: 0 auto;
    position: relative; /* Add this */
    z-index: 1; /* Add this */
}

.alert.alert-danger.neon-alert {
    background-color: #fff;
    border: 1px solid #e9e9e9;
    color: #ff3f6c; /* Myntra accent */
    max-width: 600px;
    text-align: center;
    margin: 0 auto 35px;
    padding: 15px;
    border-radius: 8px;
   
}

.product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 20px; /* Myntra-like spacing */
}

.product-card {
    background: #fff;
    border-radius: 8px;
    overflow: hidden;
    transition: transform 0.3s ease;
}

.product-card:hover {
    transform: translateY(-8px);
}

.product-image {
    height: 220px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.product-image img {
    max-width: 100%;
    max-height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.product-card:hover .product-image img {
    transform: scale(1.08);
}

.product-info {
    padding: 18px 16px;
    text-align: center;
}

.product-info h3 {
    color: #282c3f;
    font-family: 'Whitney', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
    font-weight: 600;
    font-size: 1.2rem;
    margin: 14px 0 10px 0;
}

.product-price {
    font-size: 1.1rem;
    font-weight: 600;
    color: #282c3f;
}

.product-price .original-price {
    text-decoration: line-through;
    color: #696b79;
    font-weight: 400;
    margin-right: 8px;
}

.product-price .sale-price {
    color: #ff3f6c; /* Myntra discount color */
}

.no-products.neon-no-products {
    grid-column: 1 / -1;
    color: #696b79;
    background: #f9f9f9;
    border-radius: 8px;
    text-align: center;
    font-family: 'Whitney', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
    padding: 30px 15px;
    font-size: 1.1rem;
}

.pagination {
    text-align: center;
    margin-top: 50px;
}

.page-link {
    margin: 0 8px;
    padding: 8px 16px;
    border-radius: 4px;
    border: 1px solid #e9e9e9;
    color: #282c3f;
    text-decoration: none;
    font-family: 'Whitney', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
    font-size: 1rem;
    font-weight: 500;
    transition: background 0.3s ease, color 0.3s ease;
}

.page-link:hover {
    background: #ff3f6c;
    color: #fff;
    border-color: #ff3f6c;
}

.page-link.active {
    background: #ff3f6c;
    color: #fff;
    border-color: #ff3f6c;
}


</style>