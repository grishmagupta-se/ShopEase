
<div class="container">
    <div class="products-header">
        <h1>Our Products</h1>
        
    </div>
    
    <div class="products-layout">
        
        
        
        <div class="products-grid">
            <?php if (empty($products)): ?>
                <div class="no-products">
                    <p>No products found matching your criteria.</p>
                    <p>Try adjusting your filters or browse our categories.</p>
                </div>
            <?php else: ?>
                <?php foreach ($products as $product): ?>
                    <div class="product-card">
                        <div class="product-image">
                            <a href="/product/<?php echo $product['ProductID']; ?>">
                                <?php if (!empty($product['ProductImage'])): ?>
                                    <img src="<?php echo $mediaService->getFileUrl($product['ProductImage']); ?>" alt="<?php echo htmlspecialchars($product['ProductName']); ?>" onerror="this.src='/assets/images/product-placeholder.jpg'; this.onerror=null;">
                                <?php else: ?>
                                    <img src="/assets/images/product-placeholder.jpg" alt="<?php echo htmlspecialchars($product['ProductName']); ?>">
                                <?php endif; ?>
                            </a>
                            <?php if (!empty($product['ProductSalePrice']) && $product['ProductPrice'] > $product['ProductSalePrice']): ?>
                                <?php $discount_percent = round(100 - ($product['ProductSalePrice'] / $product['ProductPrice'] * 100)); ?>
                                <div class="discount-badge">-<?php echo $discount_percent; ?>%</div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="product-info">
                            <h3 class="product-name">
                                <a href="/product/<?php echo $product['ProductID']; ?>"><?php echo htmlspecialchars($product['ProductName']); ?></a>
                            </h3>
                            
                            <div class="product-category">
                                <?php if (!empty($product['ProductCategoryID']) && !empty($product['CategoryName'])): ?>
                                    <a href="/category/<?php echo $product['ProductCategoryID']; ?>"><?php echo htmlspecialchars($product['CategoryName']); ?></a>
                                <?php else: ?>
                                    <span>Uncategorized</span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="product-price">
                                <?php if (!empty($product['ProductSalePrice'])): ?>
                                    <span class="original-price">$<?php echo number_format($product['ProductPrice'], 2); ?></span>
                                    <span class="current-price">$<?php echo number_format($product['ProductSalePrice'], 2); ?></span>
                                <?php else: ?>
                                    <span class="current-price">$<?php echo number_format($product['ProductPrice'], 2); ?></span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="product-actions">
                                <form action="/cart/add" method="post" class="add-to-cart-form">
                                    <input type="hidden" name="product_id" value="<?php echo $product['ProductID']; ?>">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="add-to-cart-btn">
                                        <i class="fas fa-shopping-cart"></i> Add to Cart
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    
    <?php if (!empty($products) && $totalPages > 1): ?>
        <div class="pagination">
            <?php if ($currentPage > 1): ?>
                <a href="/products?page=<?php echo $currentPage - 1; ?><?php echo isset($_GET['sort']) ? '&sort=' . htmlspecialchars($_GET['sort']) : ''; ?>" class="pagination-link prev">
                    <i class="fas fa-chevron-left"></i> Previous
                </a>
            <?php endif; ?>
            
            <?php for ($i = max(1, $currentPage - 2); $i <= min($totalPages, $currentPage + 2); $i++): ?>
                <a href="/products?page=<?php echo $i; ?><?php echo isset($_GET['sort']) ? '&sort=' . htmlspecialchars($_GET['sort']) : ''; ?>" class="pagination-link <?php echo $i === $currentPage ? 'active' : ''; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
            
            <?php if ($currentPage < $totalPages): ?>
                <a href="/products?page=<?php echo $currentPage + 1; ?><?php echo isset($_GET['sort']) ? '&sort=' . htmlspecialchars($_GET['sort']) : ''; ?>" class="pagination-link next">
                    Next <i class="fas fa-chevron-right"></i>
                </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<style>
    .products-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    font-family: 'Helvetica Neue', Arial, sans-serif; /* Myntra-like clean font */
}

.filter-sort-container {
    display: flex;
    gap: 15px;
}

.filter-button {
    padding: 8px 15px;
    background-color: #FFFFFF; /* White for clean look */
    border: 1px solid #E0E0E0; /* Light gray border */
    border-radius: 4px;
    cursor: pointer;
    font-weight: 500;
    color: #333;
}

.sort-select {
    padding: 8px;
    border: 1px solid #E0E0E0;
    border-radius: 4px;
    background-color: #FFFFFF;
    color: #333;
}

.products-layout {
    display: flex;
    gap: 30px;
    margin-bottom: 40px;
}

.filters-sidebar {
    flex: 0 0 250px;
    background-color: #FFFFFF; /* White background */
    padding: 20px;
    border-radius: 5px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1); /* Subtle shadow */
}

.filter-section {
    margin-bottom: 25px;
}

.filter-section h3 {
    margin-top: 0;
    margin-bottom: 15px;
    font-size: 1.1rem;
    font-weight: 600;
    border-bottom: 1px solid #F0F0F0; /* Very light border */
    padding-bottom: 10px;
    color: #333;
}

.filter-options {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.filter-option {
    display: flex;
    align-items: center;
    font-size: 0.95em;
    color: #666;
}

.filter-option input[type="checkbox"] {
    margin-right: 10px;
    accent-color: #FF3F6C; /* Pink checkbox */
}

.price-inputs {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 10px;
}

.price-inputs input {
    width: 80px;
    padding: 8px;
    border: 1px solid #E0E0E0;
    border-radius: 4px;
    background-color: #FAFAFA;
}

.price-filter-btn {
    padding: 8px 15px;
    background-color: #FF3F6C; /* Myntra pink */
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-weight: 500;
}

.price-filter-btn:hover {
    background-color: #E5355F; /* Darker pink hover */
}

.filter-actions {
    display: flex;
    gap: 10px;
}

.apply-filters-btn, .clear-filters-btn {
    padding: 8px 15px;
    border-radius: 4px;
    cursor: pointer;
    font-weight: 500;
}

.apply-filters-btn {
    background-color: #FF3F6C;
    color: white;
    border: none;
}

.apply-filters-btn:hover {
    background-color: #E5355F;
}

.clear-filters-btn {
    background-color: #FFFFFF;
    border: 1px solid #E0E0E0;
    color: #333;
}

.clear-filters-btn:hover {
    background-color: #F0F0F0;
}

.products-grid {
    flex: 1;
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 25px;
}

.product-card {
    border: none; /* Borderless for Myntra style */
    border-radius: 5px;
    overflow: hidden;
    transition: box-shadow 0.3s;
    background-color: #FFFFFF;
}

.product-card:hover {
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.product-image {
    height: 300px; /* Taller images like fashion products on Myntra */
    overflow: hidden;
    position: relative;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s;
}

.product-card:hover .product-image img {
    transform: scale(1.05);
}

.discount-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    background-color: #FF3F6C; /* Pink badge */
    color: white;
    padding: 5px 10px;
    border-radius: 3px;
    font-weight: bold;
    font-size: 0.85em;
}

.product-info {
    padding: 15px;
}

.product-name {
    margin-top: 0;
    margin-bottom: 5px;
    font-size: 1.1rem;
    font-weight: 500;
}

.product-name a {
    color: #333;
    text-decoration: none;
}

.product-name a:hover {
    color: #FF3F6C; /* Pink on hover */
}

.product-category {
    margin-bottom: 10px;
    font-size: 0.9rem;
    color: #666;
}

.product-category a {
    color: #666;
    text-decoration: none;
}

.product-category a:hover {
    color: #FF3F6C;
}

.product-price {
    margin-bottom: 15px;
}

.original-price {
    color: #999;
    text-decoration: line-through;
    margin-right: 5px;
    font-size: 0.95em;
}

.current-price {
    font-weight: bold;
    color: #FF3F6C; /* Pink price */
    font-size: 1.1em;
}

.product-actions {
    display: flex;
    gap: 10px;
}

.add-to-cart-btn {
    flex: 1;
    padding: 8px;
    background-color: #FF3F6C;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    transition: background-color 0.3s;
    font-weight: 500;
}

.add-to-cart-btn:hover {
    background-color: #E5355F;
}

.wishlist-btn {
    width: 40px;
    background-color: #FFFFFF;
    border: 1px solid #E0E0E0;
    border-radius: 4px;
    cursor: pointer;
    transition: background-color 0.3s;
}

.wishlist-btn:hover {
    background-color: #F0F0F0;
}

.no-products {
    grid-column: 1 / -1;
    text-align: center;
    padding: 50px 0;
    color: #666;
}

.pagination {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-top: 30px;
}

.pagination-link {
    display: inline-block;
    padding: 8px 15px;
    background-color: #FFFFFF;
    border: 1px solid #E0E0E0;
    border-radius: 4px;
    color: #333;
    text-decoration: none;
    font-weight: 500;
}

.pagination-link.active {
    background-color: #FF3F6C;
    color: white;
    border-color: #FF3F6C;
}

.pagination-link:hover:not(.active) {
    background-color: #F0F0F0;
}

@media (max-width: 992px) {
    .products-layout {
        flex-direction: column;
    }
    
    .filters-sidebar {
        flex: none;
        width: 100%;
        margin-bottom: 20px;
        display: none;
    }
    
    .filters-sidebar.active {
        display: block;
    }
}

</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Filter toggle for mobile
        const filterToggle = document.getElementById('filter-toggle');
        const filtersSidebar = document.getElementById('filters-sidebar');
        
        filterToggle.addEventListener('click', function() {
            filtersSidebar.classList.toggle('active');
        });
        
        // Sort select
        const sortSelect = document.getElementById('sort-select');
        
        sortSelect.addEventListener('change', function() {
            const sortValue = this.value;
            let url = new URL(window.location.href);
            
            if (sortValue !== 'default') {
                url.searchParams.set('sort', sortValue);
            } else {
                url.searchParams.delete('sort');
            }
            
            window.location.href = url.toString();
        });
        
        // Price filter
        const priceFilterBtn = document.getElementById('price-filter-btn');
        const minPriceInput = document.getElementById('min-price');
        const maxPriceInput = document.getElementById('max-price');
        
        priceFilterBtn.addEventListener('click', function() {
            const minPrice = minPriceInput.value;
            const maxPrice = maxPriceInput.value;
            
            let url = new URL(window.location.href);
            
            if (minPrice) {
                url.searchParams.set('min_price', minPrice);
            } else {
                url.searchParams.delete('min_price');
            }
            
            if (maxPrice) {
                url.searchParams.set('max_price', maxPrice);
            } else {
                url.searchParams.delete('max_price');
            }
            
            // Reset to page 1 when filtering
            url.searchParams.set('page', '1');
            
            window.location.href = url.toString();
        });
        
        // Apply all filters
        const applyFiltersBtn = document.getElementById('apply-filters');
        
        applyFiltersBtn.addEventListener('click', function() {
            let url = new URL(window.location.href);
            
            // Get selected categories
            const selectedCategories = Array.from(document.querySelectorAll('input[name="category[]"]:checked'))
                .map(checkbox => checkbox.value);
            
            url.searchParams.delete('category');
            if (selectedCategories.length > 0) {
                selectedCategories.forEach(category => {
                    url.searchParams.append('category', category);
                });
            }
            
            // Get selected ratings
            const selectedRatings = Array.from(document.querySelectorAll('input[name="rating[]"]:checked'))
                .map(checkbox => checkbox.value);
            
            url.searchParams.delete('rating');
            if (selectedRatings.length > 0) {
                selectedRatings.forEach(rating => {
                    url.searchParams.append('rating', rating);
                });
            }
            
            // Get price range
            const minPrice = minPriceInput.value;
            const maxPrice = maxPriceInput.value;
            
            if (minPrice) {
                url.searchParams.set('min_price', minPrice);
            } else {
                url.searchParams.delete('min_price');
            }
            
            if (maxPrice) {
                url.searchParams.set('max_price', maxPrice);
            } else {
                url.searchParams.delete('max_price');
            }
            
            // Preserve sort parameter
            const sortValue = sortSelect.value;
            if (sortValue !== 'default') {
                url.searchParams.set('sort', sortValue);
            }
            
            // Reset to page 1 when filtering
            url.searchParams.set('page', '1');
            
            window.location.href = url.toString();
        });
        
        // Clear all filters
        const clearFiltersBtn = document.getElementById('clear-filters');
        
        clearFiltersBtn.addEventListener('click', function() {
            // Preserve only sort parameter if it exists
            const sortValue = sortSelect.value;
            if (sortValue !== 'default') {
                window.location.href = '/products?sort=' + sortValue;
            } else {
                window.location.href = '/products';
            }
        });
        
        // Mobile responsiveness for filters
        if (window.innerWidth <= 992) {
            filtersSidebar.classList.remove('active');
        } else {
            filtersSidebar.classList.add('active');
        }
        
        window.addEventListener('resize', function() {
            if (window.innerWidth <= 992) {
                filtersSidebar.classList.remove('active');
            } else {
                filtersSidebar.classList.add('active');
            }
        });
    });
</script>
