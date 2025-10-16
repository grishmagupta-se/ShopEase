
<div class="container">

<div class="back-to-products">
    <a href="/products">
        <i class="fas fa-arrow-left"></i> Back to Products
    </a>
</div>
    <div class="product-detail">
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger">
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>
        
        <div class="product-breadcrumb">
            <a href="/">Home</a> &gt; 
            <a href="/products">Products</a> 
            <?php if (!empty($product['CategoryName'])): ?>
                &gt; <a href="/category/<?php echo $product['ProductCategoryID']; ?>"><?php echo htmlspecialchars($product['CategoryName']); ?></a>
            <?php endif; ?>
            &gt; <?php echo htmlspecialchars($product['ProductName']); ?>
        </div>
        
        <div class="product-content">
            <div class="product-gallery">
                <?php 
                $productImage = $product['ProductImage'] ?? null;
                $imageUrl = $mediaService->getFileUrl($productImage);
                ?>
                <img src="<?= $imageUrl ?>" alt="<?= htmlspecialchars($product['ProductName']) ?>" class="product-image">
                
                <?php if (count($productImages) > 1): ?>
                    <div class="thumbnail-images">
                        <?php foreach ($productImages as $image): ?>
                            <div class="thumbnail" data-image="<?php echo $mediaService->getFileUrl($image['ImagePath']); ?>">
                                <img src="<?php echo $mediaService->getFileUrl($image['ImagePath']); ?>" 
                                     alt="<?php echo htmlspecialchars($product['ProductName']); ?> thumbnail">
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="product-info">
                <h1 class="product-title"><?php echo htmlspecialchars($product['ProductName']); ?></h1>
                
                <?php if (!empty($product['ProductSKU'])): ?>
                    <div class="product-sku">SKU: <?php echo htmlspecialchars($product['ProductSKU']); ?></div>
                <?php endif; ?>
                
                <div class="product-price-container">
                    <?php if (!empty($product['ProductSalePrice'])): ?>
                        <div class="product-original-price">$<?php echo number_format($product['ProductPrice'], 2); ?></div>
                        <div class="product-sale-price">$<?php echo number_format($product['ProductSalePrice'], 2); ?></div>
                        <div class="product-discount">
                            <?php 
                                $discount = (($product['ProductPrice'] - $product['ProductSalePrice']) / $product['ProductPrice']) * 100;
                                echo 'Save ' . round($discount) . '%';
                            ?>
                        </div>
                    <?php else: ?>
                        <div class="product-price">$<?php echo number_format($product['ProductPrice'], 2); ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="product-stock">
                    <?php if ($product['ProductStock'] > 0): ?>
                        <span class="in-stock">In Stock (<?php echo $product['ProductStock']; ?>)</span>
                    <?php else: ?>
                        <span class="out-of-stock">Out of Stock</span>
                    <?php endif; ?>
                </div>
                
                <?php if ($product['ProductStock'] > 0): ?>
                    <form class="add-to-cart-form" action="/cart/add" method="post">
                        <input type="hidden" name="product_id" value="<?php echo $product['ProductID']; ?>">
                        
                        <div class="quantity-selector">
                            <label for="quantity">Quantity:</label>
                            <div class="quantity-controls">
                                <button type="button" class="quantity-btn minus">-</button>
                                <input type="number" id="quantity" name="quantity" value="1" min="1" max="<?php echo $product['ProductStock']; ?>">
                                <button type="button" class="quantity-btn plus">+</button>
                            </div>
                        </div>
                        
                        <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                    </form>
                <?php endif; ?>
                
                <?php if (!empty($product['ProductDescription'])): ?>
                    <div class="product-description">
                        <h3>Description</h3>
                        <div class="description-content">
                            <?php echo nl2br(htmlspecialchars($product['ProductDescription'])); ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <?php if (!empty($relatedProducts)): ?>
            <div class="related-products">
                <h2>Related Products</h2>
                <div class="product-grid">
                    <?php foreach ($relatedProducts as $relatedProduct): ?>
                        <div class="product-card">
                            <a href="/product/<?php echo $relatedProduct['ProductID']; ?>">
                                <div class="product-image">
                                    <?php if (!empty($relatedProduct['ProductImage'])): ?>
                                        <img src="<?php echo $mediaService->getFileUrl($relatedProduct['ProductImage']); ?>" 
                                             alt="<?php echo htmlspecialchars($relatedProduct['ProductName']); ?>"
                                             style="width: 100%; height: 100%; object-fit: cover;">
                                    <?php else: ?>
                                        <img src="/assets/images/product-placeholder.jpg" 
                                             alt="<?php echo htmlspecialchars($relatedProduct['ProductName']); ?>"
                                             style="width: 100%; height: 100%; object-fit: cover;">
                                    <?php endif; ?>
                                </div>
                                <div class="product-info">
                                    <h3><?php echo htmlspecialchars($relatedProduct['ProductName']); ?></h3>
                                    <div class="product-price">
                                        <?php if (!empty($relatedProduct['ProductSalePrice'])): ?>
                                            <span class="original-price">$<?php echo number_format($relatedProduct['ProductPrice'], 2); ?></span>
                                            <span class="sale-price">$<?php echo number_format($relatedProduct['ProductSalePrice'], 2); ?></span>
                                        <?php else: ?>
                                            <span>$<?php echo number_format($relatedProduct['ProductPrice'], 2); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .back-to-products {
        margin-top: 30px;
        margin-bottom: 20px;
        text-align: left;
    }

    .back-to-products a {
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

    .back-to-products a:hover {
        background-color: #E5355F;
    }

    .back-to-products a i {
        margin-right: 8px;
    }
    .product-detail {
    margin: 50px 0;
    font-family: 'Helvetica Neue', Arial, sans-serif;
}

.product-breadcrumb {
    margin-bottom: 25px;
    font-size: 0.85rem;
    text-transform: uppercase;
    color: #999;
}

.product-breadcrumb a {
    color: #999;
    text-decoration: none;
    font-weight: 500;
    letter-spacing: 0.05em;
}

.product-breadcrumb a:hover {
    color: #FF3F6C;
    border-bottom: 1px solid #FF3F6C;
}

.product-content {
    display: flex;
    flex-wrap: wrap;
    margin-bottom: 60px;
    gap: 40px;
}

.product-gallery {
    flex: 0 0 45%;
    max-width: 45%;
    padding-right: 20px;
}

.main-image {
    border: none;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    margin-bottom: 20px;
}

.main-image img {
    width: 100%;
    height: auto;
    display: block;
    transition: transform 0.3s ease;
    cursor: zoom-in;
}

.main-image img:hover {
    transform: scale(1.1);
}

.thumbnail-images {
    display: flex;
    gap: 15px;
    justify-content: flex-start;
}

.thumbnail {
    width: 80px;
    height: 80px;
    border: 2px solid transparent;
    border-radius: 10px;
    overflow: hidden;
    cursor: pointer;
    transition: border-color 0.25s ease;
}

.thumbnail img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.thumbnail.active {
    border-color: #FF3F6C;
    box-shadow: 0 0 10px rgba(255, 63, 108, 0.5);
}

.product-info {
    flex: 0 0 50%;
    max-width: 50%;
}

.product-title {
    margin-top: 0;
    margin-bottom: 20px;
    font-size: 2rem;
    font-weight: 700;
    color: #222;
    letter-spacing: 0.02em;
}

.product-sku {
    color: #777;
    margin-bottom: 20px;
    font-size: 0.9rem;
}

.product-price-container {
    margin-bottom: 30px;
}

.product-price {
    font-size: 2rem;
    font-weight: 700;
    color: #222;
    display: inline-block;
}

.product-original-price {
    font-size: 1.1rem;
    color: #bbb;
    text-decoration: line-through;
    margin-left: 15px;
    vertical-align: middle;
}

.product-sale-price {
    font-size: 2rem;
    font-weight: 700;
    color: #FF3F6C;
    margin-left: 15px;
    vertical-align: middle;
}

.product-discount {
    display: inline-block;
    margin-left: 15px;
    background-color: #FF3F6C;
    color: white;
    padding: 5px 12px;
    border-radius: 15px;
    font-size: 1rem;
    font-weight: 600;
    vertical-align: middle;
}

.product-stock {
    margin-bottom: 30px;
    font-size: 1.1rem;
}

.in-stock {
    color: #4CAF50;
    font-weight: 700;
}

.out-of-stock {
    color: #e53935;
    font-weight: 700;
}

.add-to-cart-form {
    margin-bottom: 40px;
}

.quantity-selector {
    margin-bottom: 20px;
}

.quantity-selector label {
    display: block;
    margin-bottom: 8px;
    font-size: 1rem;
    font-weight: 600;
}

.quantity-controls {
    display: flex;
    align-items: center;
    width: 140px;
    border: 1px solid #ddd;
    border-radius: 8px;
    overflow: hidden;
}

.quantity-btn {
    width: 40px;
    height: 40px;
    background-color: #fff;
    border: none;
    font-size: 1.4rem;
    font-weight: 600;
    color: #FF3F6C;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: background-color 0.3s;
}

.quantity-btn.minus {
    border-right: 1px solid #ddd;
}

.quantity-btn.plus {
    border-left: 1px solid #ddd;
}

.quantity-btn:hover {
    background-color: #FF3F6C;
    color: white;
}

#quantity {
    width: 60px;
    height: 40px;
    border: none;
    text-align: center;
    font-size: 1rem;
    font-weight: 700;
    color: #222;
    outline: none;
}

.add-to-cart-btn {
    display: block;
    width: 100%;
    padding: 15px;
    background-color: #FF3F6C;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 1.2rem;
    font-weight: 700;
    cursor: pointer;
    transition: background-color 0.3s;
}

.add-to-cart-btn:hover {
    background-color: #E5355F;
}

.product-description {
    margin-top: 50px;
}

.product-description h3 {
    margin-top: 0;
    margin-bottom: 20px;
    font-size: 1.5rem;
    font-weight: 600;
    border-bottom: 2px solid #eee;
    padding-bottom: 12px;
    color: #222;
}

.description-content {
    line-height: 1.8;
    font-size: 1rem;
    color: #555;
    letter-spacing: 0.02em;
}

.related-products {
    margin-top: 60px;
}

.related-products h2 {
    margin-bottom: 30px;
    font-size: 1.8rem;
    font-weight: 700;
    color: #222;
}

.product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
    gap: 25px;
}

.product-card {
    border-radius: 12px;
    overflow: hidden;
    transition: transform 0.35s cubic-bezier(0.2, 1, 0.22, 1), box-shadow 0.35s;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    background-color: #fff;
}

.product-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 12px 25px rgba(255, 63, 108, 0.3);
}

.product-card a {
    text-decoration: none;
    color: inherit;
    display: flex;
    flex-direction: column;
    height: 100%;
}

.product-card .product-image {
    height: 220px;
    overflow: hidden;
    border-radius: 12px 12px 0 0;
}

.product-card .product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.product-card:hover .product-image img {
    transform: scale(1.1);
}

.product-card .product-info {
    padding: 18px 20px;
    display: flex;
    flex-direction: column;
    flex-grow: 1;
}

.product-card .product-info h3 {
    margin: 0 0 12px;
    font-size: 1.05rem;
    font-weight: 600;
    color: #222;
    flex-grow: 1;
}

.product-card .product-price {
    font-weight: 700;
    font-size: 1.1rem;
    color: #FF3F6C;
}

.product-card .original-price {
    font-size: 0.9rem;
    text-decoration: line-through;
    color: #ccc;
    margin-left: 10px;
}

@media (max-width: 768px) {
    .product-content {
        flex-direction: column;
        gap: 30px;
    }

    .product-gallery, .product-info {
        flex: 0 0 100%;
        max-width: 100%;
        padding-right: 0;
    }

    .product-gallery {
        margin-bottom: 20px;
    }
}

</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Thumbnail image click
        const thumbnails = document.querySelectorAll('.thumbnail');
        const mainImage = document.getElementById('main-product-image');
        
        thumbnails.forEach(thumbnail => {
            thumbnail.addEventListener('click', function() {
                const imageUrl = this.getAttribute('data-image');
                mainImage.src = imageUrl;
                
                // Update active state
                thumbnails.forEach(t => t.classList.remove('active'));
                this.classList.add('active');
            });
        });
        
        // Quantity controls
        const minusBtn = document.querySelector('.quantity-btn.minus');
        const plusBtn = document.querySelector('.quantity-btn.plus');
        const quantityInput = document.getElementById('quantity');
        
        if (minusBtn && plusBtn && quantityInput) {
            const maxQuantity = parseInt(quantityInput.getAttribute('max'));
            
            minusBtn.addEventListener('click', function() {
                let currentValue = parseInt(quantityInput.value);
                if (currentValue > 1) {
                    quantityInput.value = currentValue - 1;
                }
            });
            
            plusBtn.addEventListener('click', function() {
                let currentValue = parseInt(quantityInput.value);
                if (currentValue < maxQuantity) {
                    quantityInput.value = currentValue + 1;
                }
            });
            
            // Ensure quantity is within valid range
            quantityInput.addEventListener('change', function() {
                let currentValue = parseInt(this.value);
                if (isNaN(currentValue) || currentValue < 1) {
                    this.value = 1;
                } else if (currentValue > maxQuantity) {
                    this.value = maxQuantity;
                }
            });
        }
    });
</script>
