<style>
    /* --- Categories Page Specific Styles --- */
    .filter-section {
        background-color: var(--card-glass);
        backdrop-filter: blur(12px);
        border: 1px solid var(--border-dark);
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 40px;
    }

    .search-input-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }

    .search-icon {
        position: absolute;
        left: 16px;
        color: var(--text-secondary);
        font-size: 16px;
    }

    .search-control {
        background-color: rgba(255,255,255,0.02);
        color: var(--text-primary);
        border: 1px solid var(--border-dark);
        padding: 14px 16px 14px 48px;
        border-radius: 8px;
        font-size: 15px;
        width: 100%;
        transition: all 0.3s;
    }

    .search-control:focus {
        background-color: rgba(255,255,255,0.05);
        color: var(--text-primary);
        border-color: var(--gold);
        box-shadow: 0 0 15px rgba(201, 162, 75, 0.15);
        outline: none;
    }

    .sort-control {
        background-color: rgba(255,255,255,0.02);
        color: var(--text-primary);
        border: 1px solid var(--border-dark);
        padding: 14px 16px;
        border-radius: 8px;
        font-size: 15px;
        width: 100%;
        transition: all 0.3s;
        cursor: pointer;
    }

    .sort-control:focus {
        background-color: rgba(255,255,255,0.05);
        color: var(--text-primary);
        border-color: var(--gold);
        box-shadow: 0 0 15px rgba(201, 162, 75, 0.15);
        outline: none;
    }

    .category-grid-card {
        background-color: var(--card-glass);
        border: 1px solid var(--border-dark);
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        height: 100%;
        text-decoration: none;
        display: flex;
        flex-direction: column;
    }

    .category-grid-card:hover {
        border-color: var(--gold-border);
        transform: translateY(-5px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.4);
    }

    .category-img-wrap {
        position: relative;
        padding-top: 65%; /* Aspect Ratio */
        background-color: #0d0d0e;
        overflow: hidden;
    }

    .category-img {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .category-grid-card:hover .category-img {
        transform: scale(1.05);
    }

    .category-info {
        padding: 24px;
        text-align: center;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .category-grid-name {
        font-family: 'Outfit', sans-serif;
        font-size: 19px;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 8px;
        transition: color 0.3s;
    }

    .category-grid-card:hover .category-grid-name {
        color: var(--gold);
    }

    .category-count {
        font-size: 13.5px;
        color: var(--text-secondary);
        font-weight: 500;
    }

    .no-results-msg {
        display: none;
        text-align: center;
        padding: 60px 20px;
    }
</style>

<div class="container py-5">
    <h2 class="text-center fw-bold mb-4" style="font-family: 'Outfit', sans-serif; letter-spacing: 0.5px;">Marble Statue Categories</h2>
    <p class="text-center text-secondary mb-5" style="max-width: 500px; margin: 0 auto 40px;">Browse our fine collections of handcrafted divine marble murtis and devotional artifacts.</p>
    
    <!-- Filter and Search controls -->
    <div class="filter-section">
        <div class="row g-3">
            <div class="col-md-8">
                <div class="search-input-wrap">
                    <i class="fa-solid fa-magnifying-glass search-icon"></i>
                    <input type="text" id="categorySearch" class="search-control" placeholder="Search categories by name...">
                </div>
            </div>
            <div class="col-md-4">
                <select id="categorySort" class="sort-control">
                    <option value="name_asc">Alphabetical (A - Z)</option>
                    <option value="name_desc">Alphabetical (Z - A)</option>
                    <option value="products_desc">Most Products</option>
                    <option value="products_asc">Least Products</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Category Grid list -->
    <div class="row g-4" id="categoryContainer">
        <?php if (!empty($categories)): ?>
            <?php foreach ($categories as $cat): ?>
                <div class="col-sm-6 col-md-4 col-lg-3 category-item-col" 
                     data-name="<?php echo htmlspecialchars(strtolower($cat->name)); ?>"
                     data-products="<?php echo $cat->product_count; ?>">
                    <a href="<?php echo site_url('categories/' . $cat->id); ?>" class="category-grid-card">
                        <div class="category-img-wrap">
                            <?php if (!empty($cat->image)): ?>
                                <img src="<?php echo base_url('uploads/categories/' . $cat->image); ?>" alt="<?php echo htmlspecialchars($cat->name); ?>" class="category-img" loading="lazy">
                            <?php else: ?>
                                <img src="<?php echo base_url('uploads/category_placeholder.png'); ?>" alt="No image" class="category-img" loading="lazy">
                            <?php endif; ?>
                        </div>
                        <div class="category-info">
                            <h4 class="category-grid-name"><?php echo htmlspecialchars($cat->name); ?></h4>
                            <span class="category-count"><?php echo $cat->product_count; ?> <?php echo ($cat->product_count == 1) ? 'Product' : 'Products'; ?></span>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <i class="fa-solid fa-folder-open text-muted mb-3" style="font-size: 48px;"></i>
                <p class="text-secondary">No categories found.</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- No results message -->
    <div class="no-results-msg" id="noResultsWrap">
        <i class="fa-solid fa-folder-minus text-muted mb-3" style="font-size: 48px;"></i>
        <p class="text-secondary fs-5">No matching categories found. Try a different search term.</p>
    </div>
</div>

<!-- JS Search & Filter Logic -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const searchInput = document.getElementById("categorySearch");
        const sortSelect = document.getElementById("categorySort");
        const container = document.getElementById("categoryContainer");
        const noResultsWrap = document.getElementById("noResultsWrap");
        
        const items = Array.from(document.querySelectorAll(".category-item-col"));

        searchInput.addEventListener("input", filterAndSort);
        sortSelect.addEventListener("change", filterAndSort);

        function filterAndSort() {
            const query = searchInput.value.trim().toLowerCase();
            const sortBy = sortSelect.value;
            
            let visibleCount = 0;

            items.forEach(item => {
                const name = item.getAttribute("data-name");
                if (name.includes(query)) {
                    item.style.display = "block";
                    visibleCount++;
                } else {
                    item.style.display = "none";
                }
            });

            if (visibleCount === 0 && items.length > 0) {
                noResultsWrap.style.display = "block";
            } else {
                noResultsWrap.style.display = "none";
            }

            items.sort((a, b) => {
                if (sortBy === "name_asc") {
                    return a.getAttribute("data-name").localeCompare(b.getAttribute("data-name"));
                } else if (sortBy === "name_desc") {
                    return b.getAttribute("data-name").localeCompare(a.getAttribute("data-name"));
                } else if (sortBy === "products_desc") {
                    return parseInt(b.getAttribute("data-products")) - parseInt(a.getAttribute("data-products"));
                } else if (sortBy === "products_asc") {
                    return parseInt(a.getAttribute("data-products")) - parseInt(b.getAttribute("data-products"));
                }
                return 0;
            });

            items.forEach(item => container.appendChild(item));
        }
    });
</script>
