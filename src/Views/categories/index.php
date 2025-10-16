

<div class="container">
    <h1 class="page-title">Shop by Category</h1>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger">
            <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>
    
    <div class="category-grid">
        <?php if (!empty($categories)): ?>
            <?php foreach ($categories as $category): ?>
                <div class="category-card">
                    <a href="/category/<?php echo $category['CategoryID']; ?>">
                        <div class="category-image">
                            <?php if (!empty($category['CategoryImage'])): ?>
                                <img src="<?php echo $mediaService->getFileUrl($category['CategoryImage']); ?>" 
                                     alt="<?php echo htmlspecialchars($category['CategoryName']); ?>">
                            <?php else: ?>
                                <img src="/assets/images/category-placeholder.jpg" 
                                     alt="<?php echo htmlspecialchars($category['CategoryName']); ?>">
                            <?php endif; ?>
                        </div>
                        <h3><?php echo htmlspecialchars($category['CategoryName']); ?></h3>
                        <?php if (!empty($category['CategoryDescription'])): ?>
                            <p class="category-description"><?php echo htmlspecialchars(substr($category['CategoryDescription'], 0, 100)); ?><?php echo (strlen($category['CategoryDescription']) > 100) ? '...' : ''; ?></p>
                        <?php endif; ?>
                    </a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="no-results">No categories found.</p>
        <?php endif; ?>
    </div>
</div>

<style>
    .page-title {
    text-align: center;
    margin: 40px 0 20px;
    color: #282c3f; /* Myntra's dark text color */
    font-size: 24px;
    font-weight: 600;
    position: relative;
    font-family: 'Whitney', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
}

.page-title:after {
    content: '';
    display: block;
    width: 60px;
    height: 3px;
    background-color: #ff3f6c; /* Myntra's accent color */
    margin: 10px auto 0;
}

.category-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); /* Adjusted for Myntra-like spacing */
    gap: 20px; /* Tighter gap for modern look */
    margin: 40px auto;
    max-width: 1200px; /* Centered grid like Myntra */
    padding: 0 20px;
}

.category-card {
    border: none; /* Myntra cards often have no border or subtle */
    border-radius: 8px;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    background-color: #fff;
    box-shadow: 0 1px 4px rgba(40, 47, 60, 0.05); /* Subtle initial shadow */
}

.category-card:hover {
    transform: translateY(-8px); /* Enhanced lift effect */
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15); /* Deeper shadow on hover */
}

.category-card a {
    text-decoration: none;
    color: #282c3f;
    display: block;
}

.category-image {
    height: 220px; /* Slightly taller for fashion focus */
    overflow: hidden;
    position: relative;
}

.category-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease; /* Smoother scale */
}

.category-card:hover .category-image img {
    transform: scale(1.08); /* Slightly more pronounced zoom */
}

.category-card h3 {
    padding: 15px 20px 5px;
    margin: 0;
    font-size: 18px; /* Larger font for titles */
    font-weight: 600;
    color: #282c3f;
}

.category-description {
    padding: 0 20px 20px;
    margin: 0;
    color: #696b79; /* Myntra's secondary text color */
    font-size: 14px;
    line-height: 1.4;
}

.no-results {
    grid-column: 1 / -1;
    text-align: center;
    padding: 40px;
    background-color: #f9f9f9;
    border-radius: 8px;
    color: #696b79;
    font-size: 16px;
}

@media (max-width: 768px) {
    .category-grid {
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 15px;
    }
    
    .category-image {
        height: 180px;
    }
}

@media (max-width: 480px) {
    .category-grid {
        grid-template-columns: 1fr;
        padding: 0 10px;
    }
    
    .page-title {
        font-size: 20px;
    }
}

</style>
