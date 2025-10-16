<div class="container">
    <h1>Search Results</h1>
    
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php else: ?>
        <div class="search-summary">
            <?php if (empty($products)): ?>
                <p>No products found for "<?= htmlspecialchars($query) ?>".</p>
            <?php else: ?>
                <p>Found <?= count($products) ?> products for "<?= htmlspecialchars($query) ?>".</p>
            <?php endif; ?>
        </div>
        
        <?php if (!empty($products)): ?>
            <div class="product-grid">
                <?php foreach ($products as $product): ?>
                    <div class="product-card">
                        <a href="/product/<?= $product['ProductID'] ?>">
                            <div class="product-image">
                                <?php 
                                $imageUrl = $mediaService->getFileUrl($product['ProductImage'] ?? '');
                                ?>
                                <img src="<?= $imageUrl ?>" alt="<?= htmlspecialchars($product['ProductName']) ?>">
                            </div>
                            <div class="product-details">
                                <h3 class="product-name"><?= htmlspecialchars($product['ProductName']) ?></h3>
                                <div class="product-price">
                                    <?php if (!empty($product['ProductSalePrice'])): ?>
                                        <span class="original-price">$<?= number_format($product['ProductPrice'], 2) ?></span>
                                        <span class="sale-price">$<?= number_format($product['ProductSalePrice'], 2) ?></span>
                                    <?php else: ?>
                                        <span>$<?= number_format($product['ProductPrice'], 2) ?></span>
                                    <?php endif; ?>
                                </div>
                                <?php if (!empty($product['CategoryName'])): ?>
                                    <div class="product-category">
                                        <span><?= htmlspecialchars($product['CategoryName']) ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<style>
    .search-summary {
        margin-bottom: 20px;
        color: #666;
    }
    
    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
    }
    
    .product-card {
        border: 1px solid #eee;
        border-radius: 5px;
        overflow: hidden;
        transition: transform 0.3s, box-shadow 0.3s;
    }
    
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .product-card a {
        text-decoration: none;
        color: inherit;
    }
    
    .product-image {
        height: 200px;
        overflow: hidden;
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
    
    .product-details {
        padding: 15px;
    }
    
    .product-name {
        margin: 0 0 10px;
        font-size: 1rem;
    }
    
    .product-price {
        font-weight: bold;
        margin-bottom: 5px;
    }
    
    .original-price {
        text-decoration: line-through;
        color: #999;
        margin-right: 5px;
    }
    
    .sale-price {
        color: #e53935;
    }
    
    .product-category {
        font-size: 0.9rem;
        color: #666;
    }
</style>