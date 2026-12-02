<style>
    /* --- Categories Page Specific Styles --- */
    .page-hero-banner {
        background: radial-gradient(circle at 50% 0%, rgba(212, 175, 55, 0.09), transparent 65%), var(--bg-dark);
        border-bottom: 1px solid var(--border-dark);
        padding: 44px 0 36px;
        text-align: center;
    }

    .page-hero-title {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(1.75rem, 3.8vw, 2.5rem);
        font-weight: 800;
        color: var(--text-primary);
        margin-bottom: 8px;
    }

    .page-hero-subtitle {
        color: var(--text-secondary);
        font-size: 14.5px;
        max-width: 520px;
        margin: 0 auto;
    }

    .filter-section {
        background-color: var(--card-glass);
        backdrop-filter: blur(12px);
        border: 1px solid var(--border-dark);
        border-radius: 14px;
        padding: 18px;
        margin-bottom: 28px;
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
        font-size: 15px;
        pointer-events: none;
    }

    .search-control,
    .sort-control {
        background-color: rgba(255, 255, 255, 0.03);
        color: var(--text-primary);
        border: 1px solid var(--border-dark);
        border-radius: 10px;
        font-size: 14.5px;
        width: 100%;
        transition: all 0.25s;
    }

    .search-control {
        padding: 12px 16px 12px 44px;
    }

    .sort-control {
        padding: 12px 14px;
        cursor: pointer;
    }

    .sort-control option {
        background-color: #141418;
        color: #f4f4f5;
    }

    .search-control:focus,
    .sort-control:focus {
        background-color: rgba(255, 255, 255, 0.05);
        color: var(--text-primary);
        border-color: var(--gold);
        box-shadow: 0 0 14px rgba(212, 175, 55, 0.14);
        outline: none;
    }

    .category-grid-card {
        background: linear-gradient(180deg, rgba(24, 24, 29, 0.95) 0%, rgba(15, 15, 19, 0.98) 100%);
        border: 1px solid var(--border-dark);
        border-radius: 16px;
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
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.45);
    }

    .category-img-wrap {
        position: relative;
        padding-top: 72%;
        background-color: #0d0d10;
        overflow: hidden;
        border-bottom: 1px solid var(--border-dark);
    }

    .category-img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .category-grid-card:hover .category-img {
        transform: scale(1.06);
    }

    .category-placeholder-box {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Outfit', sans-serif;
        font-size: 38px;
        font-weight: 800;
        color: var(--gold);
        background: radial-gradient(circle, rgba(212, 175, 55, 0.12), transparent 70%);
    }

    .category-info {
        padding: 18px 16px;
        text-align: center;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .category-grid-name {
        font-family: 'Outfit', sans-serif;
        font-size: 17px;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 6px;
        transition: color 0.3s;
    }

    .category-grid-card:hover .category-grid-name {
        color: var(--gold);
    }

    .category-count {
        font-size: 12.5px;
        color: var(--text-secondary);
        font-weight: 500;
    }

    .no-results-msg {
        display: none;
        text-align: center;
        padding: 50px 20px;
    }

    @media (max-width: 767.98px) {
        .page-hero-banner {
            padding: 28px 0 24px;
        }
        .filter-section {
            padding: 14px;
            margin-bottom: 20px;
        }
        .category-info {
            padding: 12px 10px;
        }
        .category-grid-name {
            font-size: 14.5px;
        }
        .category-count {
            font-size: 11.5px;
        }
    }
</style>

<div class="page-hero-banner">
    <div class="container">
        <span class="text-uppercase fw-bold d-block mb-2" style="font-size: 11.5px; letter-spacing: 2px; color: var(--gold);">Explore By Craft</span>
        <h1 class="page-hero-title">Marble Statue Categories</h1>
        <p class="page-hero-subtitle">Browse our fine collections of handcrafted divine marble murtis and devotional artifacts.</p>
    </div>
</div>

<div class="container py-4 py-md-5">
    <!-- Filter and Search controls -->
    <div class="filter-section">
        <div class="row g-2 g-md-3">
            <div class="col-12 col-md-8">
                <div class="search-input-wrap">
                    <i class="fa-solid fa-magnifying-glass search-icon"></i>
                    <input type="text" id="categorySearch" class="search-control" placeholder="Search categories by name...">
                </div>
            </div>
            <div class="col-12 col-md-4">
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
    <div class="row g-3 g-md-4" id="categoryContainer">
        <?php if (!empty($categories)): ?>
            <?php foreach ($categories as $cat): ?>
                <div class="col-6 col-md-4 col-lg-3 category-item-col"
                     data-name="<?php echo htmlspecialchars(strtolower($cat->name)); ?>"
                     data-products="<?php echo (int)$cat->product_count; ?>">
                    <a href="<?php echo site_url('categories/' . $cat->id); ?>" class="category-grid-card">
                        <div class="category-img-wrap">
                            <?php if (!empty($cat->image)): ?>
                                <img src="<?php echo base_url('uploads/categories/' . $cat->image); ?>" alt="<?php echo htmlspecialchars($cat->name); ?>" class="category-img" loading="lazy" onerror="this.src='<?php echo base_url('uploads/product_placeholder.png'); ?>'">
                            <?php else: ?>
                                <div class="category-placeholder-box">
                                    <?php echo strtoupper(substr($cat->name, 0, 1)); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="category-info">
                            <h4 class="category-grid-name"><?php echo htmlspecialchars($cat->name); ?></h4>
                            <span class="category-count"><?php echo (int)$cat->product_count; ?> <?php echo ($cat->product_count == 1) ? 'Product' : 'Products'; ?></span>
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
                    item.style.display = "";
                    visibleCount++;
                } else {
                    item.style.display = "none";
                }
            });

            noResultsWrap.style.display = (visibleCount === 0 && items.length > 0) ? "block" : "none";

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
