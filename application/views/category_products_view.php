<style>
    /* --- Category Products Page Premium Styles --- */
    .category-hero-header {
        background: radial-gradient(circle at 50% 0%, rgba(212, 175, 55, 0.09), transparent 65%), var(--bg-dark);
        border-bottom: 1px solid var(--border-dark);
        padding: 44px 0 36px;
        text-align: center;
    }

    .category-hero-title {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(1.75rem, 3.8vw, 2.5rem);
        font-weight: 800;
        color: var(--text-primary);
        margin-bottom: 8px;
    }

    .category-hero-subtitle {
        color: var(--gold);
        font-size: 12px;
        letter-spacing: 2px;
        text-transform: uppercase;
        font-weight: 700;
        margin: 0;
    }

    .btn-back-link {
        color: var(--text-secondary);
        text-decoration: none;
        font-weight: 600;
        font-size: 14.5px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: color 0.25s;
    }

    .btn-back-link:hover {
        color: var(--gold);
    }

    .sidebar-filter-card {
        background-color: var(--card-glass);
        border: 1px solid var(--border-dark);
        border-radius: 14px;
        padding: 22px;
        position: sticky;
        top: 86px;
    }

    .filter-input {
        background-color: rgba(255, 255, 255, 0.03);
        color: var(--text-primary);
        border: 1px solid var(--border-dark);
        padding: 11px 14px;
        border-radius: 10px;
        width: 100%;
        font-size: 14px;
        transition: all 0.25s;
    }

    .filter-input option {
        background-color: #141418;
        color: #f4f4f5;
    }

    .filter-input:focus {
        background-color: rgba(255, 255, 255, 0.05);
        color: var(--text-primary);
        border-color: var(--gold);
        box-shadow: 0 0 12px rgba(212, 175, 55, 0.14);
        outline: none;
    }

    .mobile-toolbar-card {
        background: var(--card-glass);
        border: 1px solid var(--border-dark);
        border-radius: 12px;
        padding: 12px;
        margin-bottom: 18px;
    }

    @media (max-width: 767.98px) {
        .category-hero-header {
            padding: 28px 0 24px;
        }
    }
</style>

<!-- Hero header -->
<div class="category-hero-header">
    <div class="container">
        <p class="category-hero-subtitle mb-2">Premium Handcrafted Statue Collection</p>
        <h1 class="category-hero-title"><?php echo htmlspecialchars($category->name); ?></h1>
    </div>
</div>

<div class="container py-4 py-md-5">
    <div class="mb-4">
        <a href="<?php echo site_url('categories'); ?>" class="btn-back-link">
            <i class="fa-solid fa-arrow-left"></i> Back to Categories
        </a>
    </div>

    <div class="row g-4">
        <!-- Desktop Sidebar Filter -->
        <div class="col-lg-3 d-none d-lg-block">
            <div class="sidebar-filter-card">
                <h4 class="fw-bold mb-3 pb-2 fs-5" style="font-family: 'Outfit'; border-bottom: 1px solid var(--border-dark);">Refine Search</h4>

                <div class="mb-3">
                    <label class="form-label text-secondary small fw-bold">Search Statues</label>
                    <input type="text" id="desktopSearch" class="filter-input" placeholder="Search by name or SKU...">
                </div>

                <div class="mb-2">
                    <label class="form-label text-secondary small fw-bold">Sort By</label>
                    <select id="desktopSort" class="filter-input">
                        <option value="popular">Featured Popularity</option>
                        <option value="price_low_high">Price: Low to High</option>
                        <option value="price_high_low">Price: High to Low</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Products List Area -->
        <div class="col-lg-9 col-12">
            <!-- Mobile Inline Search + Sort -->
            <div class="mobile-toolbar-card d-lg-none">
                <div class="row g-2">
                    <div class="col-7">
                        <input type="text" id="mobileSearch" class="filter-input" placeholder="Search statues...">
                    </div>
                    <div class="col-5">
                        <select id="mobileSort" class="filter-input">
                            <option value="popular">Featured</option>
                            <option value="price_low_high">Price: Low-High</option>
                            <option value="price_high_low">Price: High-Low</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="catalog-grid" id="productsContainer">
                <?php if (!empty($products)): ?>
                    <?php foreach ($products as $prod): ?>
                        <?php
                        $is_in_stock = !isset($prod->stock) || (int)$prod->stock > 0;
                        $discount_pct = ($prod->mrp > $prod->price && $prod->mrp > 0) ? round((($prod->mrp - $prod->price) / $prod->mrp) * 100) : 0;
                        ?>
                        <div class="store-product-card product-item-col"
                             data-name="<?php echo htmlspecialchars(strtolower($prod->name . ' ' . ($prod->sku ?? ''))); ?>"
                             data-price="<?php echo $prod->price; ?>">

                            <a href="<?php echo site_url('products/' . $prod->id); ?>" class="store-product-img-wrap">
                                <?php if ($discount_pct > 0): ?>
                                    <span class="product-discount-pill"><?php echo $discount_pct; ?>% OFF</span>
                                <?php endif; ?>
                                <?php if (!$is_in_stock): ?>
                                    <span class="product-stock-pill">Out of Stock</span>
                                <?php endif; ?>
                                <?php if (!empty($prod->image)): ?>
                                    <img src="<?php echo base_url('uploads/products/' . $prod->image); ?>" alt="<?php echo htmlspecialchars($prod->name); ?>" class="store-product-img" loading="lazy" onerror="this.src='<?php echo base_url('uploads/product_placeholder.png'); ?>'">
                                <?php else: ?>
                                    <img src="<?php echo base_url('uploads/product_placeholder.png'); ?>" alt="Placeholder" class="store-product-img" loading="lazy">
                                <?php endif; ?>
                            </a>

                            <div class="store-product-body">
                                <div>
                                    <span class="store-product-cat"><?php echo htmlspecialchars($prod->category_name ?? 'Collection'); ?></span>
                                    <h4 class="store-product-title">
                                        <a href="<?php echo site_url('products/' . $prod->id); ?>">
                                            <?php echo htmlspecialchars($prod->name); ?>
                                        </a>
                                    </h4>
                                    <div class="store-price-row">
                                        <span class="store-price">₹<?php echo number_format($prod->price, 2); ?></span>
                                        <?php if ($prod->mrp > $prod->price): ?>
                                            <span class="store-mrp">₹<?php echo number_format($prod->mrp, 2); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <button onclick="addToCart(<?php echo $prod->id; ?>)" class="btn-store-cart" <?php echo !$is_in_stock ? 'disabled' : ''; ?>>
                                    <i class="fa-solid fa-cart-plus"></i>
                                    <?php echo $is_in_stock ? 'Add to Cart' : 'Out of Stock'; ?>
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-5" style="grid-column: 1 / -1;">
                        <i class="fa-solid fa-box-open text-muted mb-3" style="font-size: 48px;"></i>
                        <p class="text-secondary">No statues found inside this category.</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Empty search result alert -->
            <div id="noProductsFound" class="text-center py-5 d-none">
                <i class="fa-solid fa-circle-exclamation text-muted mb-3" style="font-size: 44px;"></i>
                <h4 class="text-white">No Statues Match Your Filters</h4>
                <p class="text-secondary">Try searching for other keywords.</p>
            </div>
        </div>
    </div>
</div>

<!-- Add to Cart Script & Filters Logic -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const desktopSearch = document.getElementById('desktopSearch');
        const desktopSort = document.getElementById('desktopSort');
        const mobileSearch = document.getElementById('mobileSearch');
        const mobileSort = document.getElementById('mobileSort');
        const productsContainer = document.getElementById('productsContainer');
        const noProductsFound = document.getElementById('noProductsFound');

        const items = Array.from(document.querySelectorAll('.product-item-col'));

        if (desktopSearch && mobileSearch) {
            desktopSearch.addEventListener('input', (e) => {
                mobileSearch.value = e.target.value;
                filterAndSort();
            });
            mobileSearch.addEventListener('input', (e) => {
                desktopSearch.value = e.target.value;
                filterAndSort();
            });
        }

        if (desktopSort && mobileSort) {
            desktopSort.addEventListener('change', (e) => {
                mobileSort.value = e.target.value;
                filterAndSort();
            });
            mobileSort.addEventListener('change', (e) => {
                desktopSort.value = e.target.value;
                filterAndSort();
            });
        }

        function filterAndSort() {
            const query = (desktopSearch ? desktopSearch.value : mobileSearch.value).trim().toLowerCase();
            const sortBy = desktopSort ? desktopSort.value : mobileSort.value;

            let visibleCount = 0;

            items.forEach(item => {
                const name = item.getAttribute('data-name');
                if (name.includes(query)) {
                    item.style.display = '';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });

            if (visibleCount === 0 && items.length > 0) {
                noProductsFound.classList.remove('d-none');
            } else {
                noProductsFound.classList.add('d-none');
            }

            items.sort((a, b) => {
                const priceA = parseFloat(a.getAttribute('data-price'));
                const priceB = parseFloat(b.getAttribute('data-price'));

                if (sortBy === 'price_low_high') {
                    return priceA - priceB;
                } else if (sortBy === 'price_high_low') {
                    return priceB - priceA;
                }
                return 0;
            });

            items.forEach(item => productsContainer.appendChild(item));
        }
    });

    async function addToCart(productId) {
        const csrfName = "<?php echo $this->security->get_csrf_token_name(); ?>";
        const csrfHash = "<?php echo $this->security->get_csrf_hash(); ?>";

        try {
            const formData = new FormData();
            formData.append('product_id', productId);
            formData.append('quantity', 1);
            formData.append(csrfName, csrfHash);

            const response = await fetch("<?php echo site_url('cart/add'); ?>", {
                method: 'POST',
                body: formData
            });
            const data = await response.json();

            document.querySelectorAll('input[name="' + data.csrf_name + '"]').forEach(inp => {
                inp.value = data.csrf_hash;
            });

            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 2600,
                timerProgressBar: true
            });

            if (data.success) {
                document.getElementById('headerCartCount').innerText = data.cart_count;
                Toast.fire({
                    icon: 'success',
                    title: data.message
                });
            } else {
                Toast.fire({
                    icon: 'error',
                    title: data.message
                });
            }
        } catch (e) {
            console.error(e);
        }
    }
</script>
