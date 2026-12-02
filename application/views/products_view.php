<style>
    /* --- Products Page Premium Styles --- */
    .products-hero-header {
        background: radial-gradient(circle at 50% 0%, rgba(212, 175, 55, 0.09), transparent 65%), var(--bg-dark);
        border-bottom: 1px solid var(--border-dark);
        padding: 44px 0 36px;
        text-align: center;
    }

    .products-hero-title {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(1.75rem, 3.8vw, 2.5rem);
        font-weight: 800;
        color: var(--text-primary);
        margin-bottom: 8px;
    }

    .products-hero-subtitle {
        color: var(--gold);
        font-size: 12px;
        letter-spacing: 2px;
        text-transform: uppercase;
        font-weight: 700;
        margin: 0;
    }

    /* Desktop Sidebar Filters */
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

    /* Mobile Inline Search & Filter Toolbar (does not overlap mobile bottom nav) */
    .mobile-toolbar-card {
        background: var(--card-glass);
        border: 1px solid var(--border-dark);
        border-radius: 12px;
        padding: 12px;
        margin-bottom: 18px;
    }

    /* Mobile Filter Bottom Sheet */
    .mobile-filter-sheet {
        position: fixed;
        bottom: -100%;
        left: 0;
        width: 100vw;
        background-color: #141418;
        border-top: 1px solid var(--gold-border);
        border-radius: 20px 20px 0 0;
        z-index: 1260;
        transition: bottom 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        padding: 22px 20px calc(24px + env(safe-area-inset-bottom));
        box-shadow: 0 -10px 35px rgba(0, 0, 0, 0.65);
    }

    .mobile-filter-sheet.open {
        bottom: 0;
    }

    .mobile-filter-overlay {
        position: fixed;
        inset: 0;
        background-color: rgba(0, 0, 0, 0.65);
        backdrop-filter: blur(4px);
        z-index: 1250;
        display: none;
    }

    .mobile-filter-overlay.open {
        display: block;
    }

    .sheet-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid var(--border-dark);
        padding-bottom: 14px;
        margin-bottom: 18px;
    }

    .btn-close-sheet {
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid var(--border-dark);
        border-radius: 50%;
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-secondary);
        font-size: 16px;
        cursor: pointer;
    }

    @media (max-width: 767.98px) {
        .products-hero-header {
            padding: 28px 0 24px;
        }
    }
</style>

<!-- Hero header -->
<div class="products-hero-header">
    <div class="container">
        <p class="products-hero-subtitle mb-2">Premium Handcrafted Marble Statues</p>
        <h1 class="products-hero-title">Divine Collections</h1>
    </div>
</div>

<div class="container py-4 py-md-5">
    <div class="row g-4">
        <!-- Desktop Sidebar Filter -->
        <div class="col-lg-3 d-none d-lg-block">
            <div class="sidebar-filter-card">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2" style="border-bottom: 1px solid var(--border-dark);">
                    <h4 class="fw-bold m-0 fs-5" style="font-family: 'Outfit';">Refine Search</h4>
                    <button type="button" onclick="resetFilters()" class="btn btn-link btn-sm p-0 text-decoration-none" style="color: var(--gold); font-size: 12px;">Reset</button>
                </div>

                <!-- Search Field -->
                <div class="mb-3">
                    <label class="form-label text-secondary small fw-bold">Search Statues</label>
                    <input type="text" id="desktopSearch" class="filter-input" placeholder="Search by name or SKU...">
                </div>

                <!-- Category Filter -->
                <?php if (!empty($categories)): ?>
                <div class="mb-3">
                    <label class="form-label text-secondary small fw-bold">Category</label>
                    <select id="desktopCategory" class="filter-input">
                        <option value="all">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat->id; ?>"><?php echo htmlspecialchars($cat->name); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>

                <!-- Sort Field -->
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
            <!-- Mobile Inline Search + Filter Trigger -->
            <div class="mobile-toolbar-card d-lg-none">
                <div class="d-flex gap-2">
                    <input type="text" id="mobileSearchInline" class="filter-input" placeholder="Search statues or SKU...">
                    <button type="button" onclick="openMobileFilters()" class="btn btn-danger flex-shrink-0 px-3 fw-semibold" style="background-color: var(--primary-red); border-radius: 10px;">
                        <i class="fa-solid fa-sliders"></i> Filter
                    </button>
                </div>
            </div>

            <!-- Results Count Bar -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-secondary small" id="resultsCountText">
                    Showing <strong class="text-white"><?php echo !empty($products) ? count($products) : 0; ?></strong> products
                </span>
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
                             data-category="<?php echo (int)$prod->category_id; ?>"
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
                        <p class="text-secondary">No statues found.</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Empty search result alert -->
            <div id="noProductsFound" class="text-center py-5 d-none">
                <i class="fa-solid fa-circle-exclamation text-muted mb-3" style="font-size: 44px;"></i>
                <h4 class="text-white">No Statues Match Your Filters</h4>
                <p class="text-secondary mb-3">Try searching for other keywords or clear your filters.</p>
                <button type="button" onclick="resetFilters()" class="btn btn-outline-light btn-sm px-4 py-2" style="border-radius: 8px;">Reset Filters</button>
            </div>
        </div>
    </div>
</div>

<!-- Mobile slide-up filter sheet -->
<div id="mobileFilterSheet" class="mobile-filter-sheet">
    <div class="sheet-header">
        <h4 class="fw-bold m-0 fs-5" style="font-family:'Outfit';">Filter &amp; Sort</h4>
        <button onclick="closeMobileFilters()" class="btn-close-sheet" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
    </div>

    <div class="sheet-body">
        <?php if (!empty($categories)): ?>
        <div class="mb-3">
            <label class="form-label text-secondary small fw-bold">Category</label>
            <select id="mobileCategory" class="filter-input">
                <option value="all">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat->id; ?>"><?php echo htmlspecialchars($cat->name); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php endif; ?>

        <div class="mb-4">
            <label class="form-label text-secondary small fw-bold">Sort By</label>
            <select id="mobileSort" class="filter-input">
                <option value="popular">Featured Popularity</option>
                <option value="price_low_high">Price: Low to High</option>
                <option value="price_high_low">Price: High to Low</option>
            </select>
        </div>

        <div class="d-flex gap-2">
            <button type="button" onclick="resetFilters(); closeMobileFilters();" class="btn btn-outline-secondary w-50 py-2" style="border-radius: 10px;">Reset</button>
            <button type="button" onclick="closeMobileFilters()" class="btn btn-danger w-50 py-2 fw-bold" style="background-color: var(--primary-red); border-radius: 10px;">Apply</button>
        </div>
    </div>
</div>
<div id="mobileFilterOverlay" class="mobile-filter-overlay" onclick="closeMobileFilters()"></div>

<!-- Add to Cart Script & Filters Logic -->
<script>
    function openMobileFilters() {
        document.getElementById('mobileFilterSheet').classList.add('open');
        document.getElementById('mobileFilterOverlay').classList.add('open');
    }

    function closeMobileFilters() {
        document.getElementById('mobileFilterSheet').classList.remove('open');
        document.getElementById('mobileFilterOverlay').classList.remove('open');
    }

    let filterAndSortFn = null;

    function resetFilters() {
        const ids = ['desktopSearch', 'mobileSearchInline'];
        ids.forEach(id => {
            const el = document.getElementById(id);
            if (el) el.value = '';
        });
        ['desktopCategory', 'mobileCategory'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.value = 'all';
        });
        ['desktopSort', 'mobileSort'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.value = 'popular';
        });
        if (filterAndSortFn) filterAndSortFn();
    }

    document.addEventListener("DOMContentLoaded", function() {
        const desktopSearch = document.getElementById('desktopSearch');
        const mobileSearchInline = document.getElementById('mobileSearchInline');
        const desktopCategory = document.getElementById('desktopCategory');
        const mobileCategory = document.getElementById('mobileCategory');
        const desktopSort = document.getElementById('desktopSort');
        const mobileSort = document.getElementById('mobileSort');
        const productsContainer = document.getElementById('productsContainer');
        const noProductsFound = document.getElementById('noProductsFound');
        const resultsCountText = document.getElementById('resultsCountText');

        const items = Array.from(document.querySelectorAll('.product-item-col'));

        function syncAndRun(source, target) {
            if (target) target.value = source.value;
            filterAndSort();
        }

        if (desktopSearch) desktopSearch.addEventListener('input', () => syncAndRun(desktopSearch, mobileSearchInline));
        if (mobileSearchInline) mobileSearchInline.addEventListener('input', () => syncAndRun(mobileSearchInline, desktopSearch));

        if (desktopCategory) desktopCategory.addEventListener('change', () => syncAndRun(desktopCategory, mobileCategory));
        if (mobileCategory) mobileCategory.addEventListener('change', () => syncAndRun(mobileCategory, desktopCategory));

        if (desktopSort) desktopSort.addEventListener('change', () => syncAndRun(desktopSort, mobileSort));
        if (mobileSort) mobileSort.addEventListener('change', () => syncAndRun(mobileSort, desktopSort));

        function filterAndSort() {
            const query = (desktopSearch ? desktopSearch.value : (mobileSearchInline ? mobileSearchInline.value : '')).trim().toLowerCase();
            const catVal = desktopCategory ? desktopCategory.value : (mobileCategory ? mobileCategory.value : 'all');
            const sortBy = desktopSort ? desktopSort.value : (mobileSort ? mobileSort.value : 'popular');

            let visibleCount = 0;

            items.forEach(item => {
                const name = item.getAttribute('data-name') || '';
                const itemCat = item.getAttribute('data-category');
                const matchesSearch = name.includes(query);
                const matchesCat = (catVal === 'all' || itemCat === catVal);

                if (matchesSearch && matchesCat) {
                    item.style.display = '';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });

            if (resultsCountText) {
                resultsCountText.innerHTML = `Showing <strong class="text-white">${visibleCount}</strong> product${visibleCount === 1 ? '' : 's'}`;
            }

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

        filterAndSortFn = filterAndSort;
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
