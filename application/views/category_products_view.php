<style>
    /* --- Category Products Page Premium Styles --- */
    .category-hero-header {
        background: linear-gradient(180deg, rgba(201,162,75,0.05) 0%, transparent 100%), var(--bg-dark);
        border-bottom: 1px solid var(--border-dark);
        padding: 60px 0;
        text-align: center;
        position: relative;
    }

    .category-hero-title {
        font-family: 'Outfit', sans-serif;
        font-size: 38px;
        font-weight: 800;
        color: var(--text-primary);
        margin-bottom: 8px;
    }

    .category-hero-subtitle {
        color: var(--gold);
        font-size: 13px;
        letter-spacing: 2px;
        text-transform: uppercase;
        font-weight: 700;
    }

    .back-btn-wrap {
        margin-bottom: 30px;
    }

    .btn-back-link {
        color: var(--text-secondary);
        text-decoration: none;
        font-weight: 600;
        font-size: 15px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: color 0.25s;
    }

    .btn-back-link:hover {
        color: var(--gold);
    }

    /* Fluid Product Grid */
    .fluid-product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 24px;
    }

    .product-card {
        background-color: var(--card-glass);
        border: 1px solid var(--border-dark);
        border-radius: 12px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        height: 100%;
        position: relative;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        max-width: 320px;
        width: 100%;
    }

    .product-img-wrap {
        position: relative;
        padding-top: 100%;
        background-color: #0d0d0e;
        overflow: hidden;
        border-bottom: 1px solid var(--border-dark);
    }

    .product-img {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    /* Floating Add to Cart Touch Target >= 48px */
    .quick-add-btn {
        position: absolute;
        bottom: 12px;
        right: 12px;
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background-color: var(--primary-red);
        color: white;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        z-index: 10;
        box-shadow: 0 4px 15px rgba(220, 38, 38, 0.3);
        transition: all 0.25s;
    }

    .quick-add-btn:hover {
        background-color: var(--hover-red);
        transform: scale(1.08);
    }

    .product-info-wrap {
        padding: 20px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .product-cat {
        font-size: 11px;
        color: var(--gold);
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 6px;
    }

    .product-name-link {
        font-family: 'Outfit', sans-serif;
        text-decoration: none;
        color: var(--text-primary);
        font-weight: 600;
        font-size: 16px;
        line-height: 1.4;
        transition: color 0.2s;
    }

    .product-name-link:hover {
        color: var(--gold);
    }

    .product-price-row {
        display: flex;
        align-items: baseline;
        gap: 8px;
        margin-top: 6px;
    }

    .product-price {
        font-size: 18px;
        font-weight: 700;
        color: var(--primary-red);
    }

    .product-mrp {
        font-size: 13.5px;
        color: var(--text-secondary);
        text-decoration: line-through;
    }

    /* Desktop Sidebar Filters */
    .sidebar-filter-card {
        background-color: var(--card-glass);
        border: 1px solid var(--border-dark);
        border-radius: 12px;
        padding: 24px;
        position: sticky;
        top: 100px;
    }

    /* Mobile Sticky Filter Trigger Button */
    .mobile-filter-bar {
        position: fixed;
        bottom: 24px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 1000;
        width: calc(100% - 40px);
        max-width: 360px;
    }

    .btn-filter-trigger {
        width: 100%;
        background-color: var(--primary-red);
        color: white;
        border: none;
        font-family: 'Outfit', sans-serif;
        font-weight: 700;
        font-size: 15px;
        padding: 14px 24px;
        border-radius: 50px;
        box-shadow: 0 10px 25px rgba(220, 38, 38, 0.45);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.25s;
    }

    .btn-filter-trigger:hover {
        background-color: var(--hover-red);
        transform: scale(1.02);
    }

    /* Mobile Filter Bottom Sheet */
    .mobile-filter-sheet {
        position: fixed;
        bottom: -100%;
        left: 0;
        width: 100vw;
        background-color: var(--card-glass);
        backdrop-filter: blur(20px);
        border-top: 1px solid var(--gold-border);
        border-radius: 20px 20px 0 0;
        z-index: 1100;
        transition: bottom 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        padding: 24px;
        box-shadow: 0 -10px 30px rgba(0,0,0,0.5);
    }

    .mobile-filter-sheet.open {
        bottom: 0;
    }

    .mobile-filter-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background-color: rgba(0,0,0,0.6);
        z-index: 1090;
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
        padding-bottom: 16px;
        margin-bottom: 20px;
    }

    .btn-close-sheet {
        background: none;
        border: none;
        color: var(--text-secondary);
        font-size: 20px;
        cursor: pointer;
    }

    /* Form controls styles */
    .filter-input {
        background-color: rgba(255,255,255,0.02);
        color: var(--text-primary);
        border: 1px solid var(--border-dark);
        padding: 12px 14px;
        border-radius: 8px;
        width: 100%;
        transition: all 0.3s;
    }

    .filter-input:focus {
        background-color: rgba(255,255,255,0.04);
        color: var(--text-primary);
        border-color: var(--gold);
        box-shadow: 0 0 12px rgba(201, 162, 75, 0.15);
        outline: none;
    }

    /* Media queries */
    @media (hover: hover) {
        .product-card:hover {
            border-color: var(--gold-border);
            transform: translateY(-6px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.4);
        }
        .product-card:hover .product-img {
            transform: scale(1.05);
        }
    }

    @media (hover: none) {
        .product-card {
            border-color: var(--border-dark);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
    }
</style>

<!-- Hero header -->
<div class="category-hero-header">
    <div class="container">
        <h1 class="category-hero-title"><?php echo htmlspecialchars($category->name); ?></h1>
        <p class="category-hero-subtitle">Premium Handcrafted Statue Collection</p>
    </div>
</div>

<div class="container py-5">
    <!-- Back Button -->
    <div class="back-btn-wrap">
        <a href="<?php echo site_url('categories'); ?>" class="btn-back-link">
            <i class="fa-solid fa-arrow-left"></i> Back to Categories
        </a>
    </div>

    <div class="row">
        <!-- Desktop Sidebar Filter (Visible only on Large Screens) -->
        <div class="col-lg-3 d-none d-lg-block">
            <div class="sidebar-filter-card">
                <h4 class="fw-bold mb-4" style="font-family: 'Outfit'; border-bottom: 1px solid var(--border-dark); padding-bottom: 12px;">Refine Search</h4>
                
                <!-- Search Field -->
                <div class="mb-4">
                    <label class="form-label text-secondary small fw-bold">Search Statues</label>
                    <input type="text" id="desktopSearch" class="filter-input" placeholder="Search by name...">
                </div>

                <!-- Sort Field -->
                <div class="mb-4">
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
            <div class="fluid-product-grid" id="productsContainer">
                <?php if (!empty($products)): ?>
                    <?php foreach ($products as $prod): ?>
                        <div class="product-card product-item-col" 
                             data-name="<?php echo htmlspecialchars(strtolower($prod->name)); ?>"
                             data-price="<?php echo $prod->price; ?>">
                            
                            <!-- Image Wrap with floating quick add -->
                            <div class="product-img-wrap">
                                <a href="<?php echo site_url('products/' . $prod->id); ?>">
                                    <?php if (!empty($prod->image)): ?>
                                        <img src="<?php echo base_url('uploads/products/' . $prod->image); ?>" alt="<?php echo htmlspecialchars($prod->name); ?>" class="product-img" loading="lazy">
                                    <?php else: ?>
                                        <img src="<?php echo base_url('uploads/product_placeholder.png'); ?>" alt="Placeholder" class="product-img" loading="lazy">
                                    <?php endif; ?>
                                </a>
                                
                                <!-- Floating Quick Add -->
                                <button onclick="event.preventDefault(); addToCart(<?php echo $prod->id; ?>);" class="quick-add-btn" title="Quick Add">
                                    <i class="fa-solid fa-cart-plus"></i>
                                </button>
                            </div>
                            
                            <!-- Details info -->
                            <div class="product-info-wrap">
                                <div>
                                    <span class="product-cat"><?php echo htmlspecialchars($prod->category_name ?? 'Collection'); ?></span>
                                    <h4 class="mb-2" style="font-size: 16px;">
                                        <a href="<?php echo site_url('products/' . $prod->id); ?>" class="product-name-link">
                                            <?php echo htmlspecialchars($prod->name); ?>
                                        </a>
                                    </h4>
                                    
                                    <div class="product-price-row">
                                        <span class="product-price">₹<?php echo number_format($prod->price, 2); ?></span>
                                        <?php if ($prod->mrp > $prod->price): ?>
                                            <span class="product-mrp">₹<?php echo number_format($prod->mrp, 2); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-5">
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

<!-- Sticky mobile filter action trigger -->
<div class="mobile-filter-bar d-lg-none">
    <button onclick="openMobileFilters()" class="btn-filter-trigger">
        <i class="fa-solid fa-sliders"></i> Filter & Sort
    </button>
</div>

<!-- Mobile slide-up filter sheet -->
<div id="mobileFilterSheet" class="mobile-filter-sheet">
    <div class="sheet-header">
        <h4 class="fw-bold m-0" style="font-family:'Outfit';">Filter & Sort</h4>
        <button onclick="closeMobileFilters()" class="btn-close-sheet"><i class="fa-solid fa-xmark"></i></button>
    </div>
    
    <div class="sheet-body">
        <div class="mb-4">
            <label class="form-label text-secondary small fw-bold">Search Statues</label>
            <input type="text" id="mobileSearch" class="filter-input" placeholder="Search by name...">
        </div>
        
        <div class="mb-4">
            <label class="form-label text-secondary small fw-bold">Sort By</label>
            <select id="mobileSort" class="filter-input">
                <option value="popular">Featured Popularity</option>
                <option value="price_low_high">Price: Low to High</option>
                <option value="price_high_low">Price: High to Low</option>
            </select>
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
            const query = desktopSearch.value.trim().toLowerCase();
            const sortBy = desktopSort.value;
            
            let visibleCount = 0;

            items.forEach(item => {
                const name = item.getAttribute('data-name');
                if (name.includes(query)) {
                    item.style.display = 'block';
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
                timer: 3000,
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
