@extends('front.layouts.app')
@section('content')

@php
    $colorArr = $colorArr ?? [];
    $sizeArr = $sizeArr ?? [];
    $pageHeading = !empty($category->name) ? $category->name : 'Curated Jewellery';
    $isCollectionPage = ($categoryType ?? '') === 'collection';
    $hasMore = method_exists($results, 'hasMorePages') ? $results->hasMorePages() : false;
    $nextUrl = method_exists($results, 'nextPageUrl') ? $results->nextPageUrl() : '';
    $heroImage = !empty($category->image)
        ? asset('uploads/categories/' . $category->image)
        : asset('assets/front/8thniqjewells/assets/img/slider/slide-1.jpg');
@endphp

<!-- Editorial Category / Collection Hero Banner -->
<section class="about-hero-banner shop-hero-banner" style="background-image: url('{{ $heroImage }}');">
    <div class="container">
        <div class="about-hero-inner shop-hero-inner">
            <nav class="about-breadcrumb shop-breadcrumb-center" aria-label="breadcrumb">
                <a href="{{ url('/') }}">Home</a>
                @if(!empty($grandParent) && !empty($grandParent->name))
                    <span>/</span>
                    <a href="{{ url($grandParent->slug) }}">{{ $grandParent->name }}</a>
                @endif
                @if(!empty($parent) && !empty($parent->name))
                    <span>/</span>
                    <a href="{{ url($parent->slug) }}">{{ $parent->name }}</a>
                @endif
                <span>/</span>
                <span>{{ $pageHeading }}</span>
            </nav>
            <h1 class="about-hero-title">{{ $pageHeading }}</h1>
        </div>
    </div>
</section>

<!-- Main Shop Showcase -->
<main class="main-bg shop-luxury-main">
    <div class="shop-main-wrapper shop-luxury-wrapper">
        <div class="container">
            <div class="shop-drawer-backdrop" id="shopDrawerBackdrop"></div>
            <div class="row g-4">
                <!-- Filter Sidebar -->
                <div class="col-xl-3 col-lg-4 shop-sidebar-col" id="shopSidebarCol">
                    <div class="sidebar-wrapper shop-sidebar-card">
                        <div class="shop-sidebar-head">
                            <div>
                                <span class="about-section-eyebrow">Refine Selection</span>
                                <h3>Filters</h3>
                            </div>
                            <div class="shop-sidebar-head-actions">
                                <a href="{{ url()->current() }}" class="shop-reset-link">Reset</a>
                                <button type="button" class="shop-drawer-close d-lg-none" id="shopDrawerClose" aria-label="Close filters">&times;</button>
                            </div>
                        </div>

                        <div class="sidebar-body">
                            <div class="accordion" id="general-question">
                                <div class="card">
                                    <div class="card-header" id="headingOne">
                                        <h5 class="mb-0">
                                            <button class="accordio-heading" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#collapseOne" aria-expanded="true"
                                                aria-controls="collapseOne">
                                                Categories
                                            </button>
                                        </h5>
                                    </div>
                                    <div id="collapseOne" class="collapse show" aria-labelledby="headingOne"
                                        data-bs-parent="#general-question">
                                        <div class="card-body">
                                            <div class="filter-check">
                                                @if(!empty($categoriesData) && count($categoriesData) > 0)
                                                    @foreach($categoriesData as $cat)
                                                        <label class="container">
                                                            {{ @$cat->name }}
                                                            <input type="checkbox" name="categories[]" data-category-filter
                                                                value="{{ $cat->id }}" {{ in_array($cat->id, (array) request('categories', [])) ? 'checked' : '' }}>
                                                            <span class="checkmark"></span>
                                                        </label>
                                                    @endforeach
                                                @else
                                                    <p class="shop-filter-empty">Showing all {{ $pageHeading }} styles</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card">
                                    <div class="card-header" id="headingTwo">
                                        <h5 class="mb-0">
                                            <button class="accordio-heading" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#collapseTwo" aria-expanded="true"
                                                aria-controls="collapseTwo">
                                                Collection
                                            </button>
                                        </h5>
                                    </div>
                                    <div id="collapseTwo" class="collapse show" aria-labelledby="headingTwo"
                                        data-bs-parent="#general-question">
                                        <div class="card-body">
                                            <div class="filter-check">
                                                @if(!empty($collectionCat))
                                                    @foreach($collectionCat as $collection)
                                                        <label class="container">
                                                            {{ @$collection->name }}
                                                            <input type="checkbox" name="collections[]" data-collection-filter
                                                                value="{{ $collection->id }}" {{ in_array($collection->id, (array) request('collections', [])) ? 'checked' : '' }}>
                                                            <span class="checkmark"></span>
                                                        </label>
                                                    @endforeach
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card">
                                    <div class="card-header" id="headingThree">
                                        <h5 class="mb-0">
                                            <button class="accordio-heading" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#collapseThree" aria-expanded="true"
                                                aria-controls="collapseThree">
                                                Metal Color
                                            </button>
                                        </h5>
                                    </div>
                                    <div id="collapseThree" class="collapse show" aria-labelledby="headingThree"
                                        data-bs-parent="#general-question">
                                        <div class="card-body">
                                            <div class="filter-check">
                                                <label class="container">
                                                    Rose Gold
                                                    <input type="checkbox">
                                                    <span class="checkmark"></span>
                                                </label>
                                                <label class="container">
                                                    White Gold
                                                    <input type="checkbox">
                                                    <span class="checkmark"></span>
                                                </label>
                                                <label class="container">
                                                    White and Rose Gold
                                                    <input type="checkbox">
                                                    <span class="checkmark"></span>
                                                </label>
                                                <label class="container">
                                                    Yellow Gold
                                                    <input type="checkbox">
                                                    <span class="checkmark"></span>
                                                </label>
                                                <label class="container">
                                                    Yellow and White Gold
                                                    <input type="checkbox">
                                                    <span class="checkmark"></span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card">
                                    <div class="card-header" id="headingfive">
                                        <h5 class="mb-0">
                                            <button class="accordio-heading" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#collapseFour" aria-expanded="true"
                                                aria-controls="collapseFour">
                                                Price
                                            </button>
                                        </h5>
                                    </div>
                                    <div id="collapseFour" class="collapse show" aria-labelledby="headingfive"
                                        data-bs-parent="#general-question">
                                        <div class="card-body">
                                            <div class="price-filter">
                                                <div class="middle">
                                                    <div class="multi-range-slider">
                                                        <input type="range" id="input-left" class="range2" min="0"
                                                            max="100" value="25"
                                                            onmousemove="rangeLeftSlider(this.value)">
                                                        <input type="range" id="input-right" class="range2" min="0"
                                                            max="100" value="75"
                                                            onmousemove="rangeRightSlider(this.value)">

                                                        <div class="slider">
                                                            <div class="track"></div>
                                                            <div class="range"></div>
                                                            <div class="thumb left"></div>
                                                            <div class="thumb right"></div>
                                                        </div>
                                                    </div>
                                                    <div id="multi_range">
                                                        ₹<span id="range2LeftValue">25</span>
                                                        <span style="float:right;">₹<span id="range2RightValue">75</span></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Grid Column -->
                <div class="col-xl-9 col-lg-8">
                    <div class="shop-product-wrapper">
                        <!-- Refined Top Bar -->
                        <div class="shop-top-bar shop-luxury-toolbar">
                            <div class="shop-toolbar-left">
                                <button type="button" id="desktopFilterDrawerBtn" class="shop-filter-drawer-btn d-none d-lg-inline-flex" aria-label="Open filters">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <line x1="4" y1="7" x2="20" y2="7" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                                        <circle cx="9" cy="7" r="2.2" fill="#ffffff" stroke="currentColor" stroke-width="1.6"/>
                                        <line x1="4" y1="17" x2="20" y2="17" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                                        <circle cx="15" cy="17" r="2.2" fill="#ffffff" stroke="currentColor" stroke-width="1.6"/>
                                    </svg>
                                    <span>Filter</span>
                                </button>
                                <span class="shop-count-label">
                                    Showing <strong id="shopResultCount">{{ $totalResults ?? $results->count() }}</strong> {{ ($totalResults ?? $results->count()) === 1 ? 'Creation' : 'Creations' }}
                                </span>
                                <span class="shop-active-cat-chip">{{ $pageHeading }}</span>
                            </div>
                            <div class="shop-toolbar-right-group">
                                <div class="search-list shop-toolbar-search">
                                    <div class="form-group">
                                        <input type="text" id="searchlist" class="form-control search" placeholder="Search pieces..."
                                            value="{{ request('searchlist') }}" autocomplete="off" />
                                        <button id="searchlist-submit" class="search" type="button" aria-label="Search products">
                                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M11.5 21C16.7467 21 21 16.7467 21 11.5C21 6.25329 16.7467 2 11.5 2C6.25329 2 2 6.25329 2 11.5C2 16.7467 6.25329 21 11.5 21Z"
                                                    stroke="#FFB932" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M22 22L20 20" stroke="#FFB932" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                                <div class="top-bar-right mobile-none">
                                    <div class="product-short">
                                        <span class="shop-sort-label">Sort:</span>
                                        <select class="nice-select" name="sortBy" id="product-sort">
                                            <option value="" {{ request('sortBy') ? '' : 'selected' }}>Featured</option>
                                            <option value="a_z" {{ request('sortBy') === 'a_z' ? 'selected' : '' }}>Name (A - Z)</option>
                                            <option value="z_a" {{ request('sortBy') === 'z_a' ? 'selected' : '' }}>Name (Z - A)</option>
                                            <option value="low_high" {{ request('sortBy') === 'low_high' ? 'selected' : '' }}>Price (Low to High)</option>
                                            <option value="high_low" {{ request('sortBy') === 'high_low' ? 'selected' : '' }}>Price (High to Low)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 3-Column Luxury Product Grid -->
                        <div class="shop-product-wrap shop-luxury-grid grid row" data-empty-state-url="{{ route('front-shop.index') }}">
                            @if($results->isNotEmpty())
                                @include('front.modules.shop.product_cards', [
                                    'results' => $results,
                                    'colorArr' => $colorArr,
                                    'sizeArr' => $sizeArr,
                                    'isWishlisteddata' => $isWishlisteddata ?? []
                                ])
                            @else
                                <div class="col-12">
                                    <div class="empty-products-wrap">
                                        <div class="empty-products-card">
                                            <div class="empty-products-icon" aria-hidden="true">
                                                <svg width="42" height="42" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M3 7.5C3 6.67 3.67 6 4.5 6H19.5C20.33 6 21 6.67 21 7.5V18.5C21 19.33 20.33 20 19.5 20H4.5C3.67 20 3 19.33 3 18.5V7.5Z" stroke="currentColor" stroke-width="1.6"/>
                                                    <path d="M8 10H16" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                                                    <path d="M9 14H15" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                                                    <path d="M7.5 6L9 3.5H15L16.5 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </div>
                                            <h4>No products found</h4>
                                            <p>Try a different search term or clear your filters to explore more pieces from our collection.</p>
                                            <div class="empty-products-actions">
                                                <a href="{{ url()->current() }}" class="empty-products-button">Clear filters</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div id="product-load-more" data-next-url="{{ $nextUrl }}"
                            class="text-center py-4 shop-load-more" @if(!$hasMore) hidden @endif>
                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                            <span class="ms-2">Loading more creations...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Mobile Sticky Sort & Filter Bar -->
<div class="filter-mobile">
    <div class="row g-0 align-items-center">
        <div class="col-6">
            <div class="nice-select" tabindex="0">
                <span class="current mobile-filter">SORT BY</span>
                <ul class="list">
                    <li data-value="" class="option {{ request('sortBy') ? '' : 'selected focus' }}">Featured</li>
                    <li data-value="a_z" class="option {{ request('sortBy') === 'a_z' ? 'selected focus' : '' }}">Name (A - Z)</li>
                    <li data-value="z_a" class="option {{ request('sortBy') === 'z_a' ? 'selected focus' : '' }}">Name (Z - A)</li>
                    <li data-value="low_high" class="option {{ request('sortBy') === 'low_high' ? 'selected focus' : '' }}">Price (Low to High)</li>
                    <li data-value="high_low" class="option {{ request('sortBy') === 'high_low' ? 'selected focus' : '' }}">Price (High to Low)</li>
                </ul>
            </div>
        </div>
        <div class="col-6">
            <button type="button" id="mobileFilterDrawerBtn" class="mobile-filter shop-mobile-filter-trigger">
                <i class="fa-solid fa-sliders"></i> FILTERS
            </button>
        </div>
    </div>
</div>

<script>
    (() => {
        const loader = document.getElementById('product-load-more');
        const productGrid = document.querySelector('.shop-product-wrap');
        const emptyStateUrl = productGrid?.dataset.emptyStateUrl || '/shop';
        const searchInput = document.getElementById('searchlist');
        const sortSelect = document.getElementById('product-sort');
        const resultCountEl = document.getElementById('shopResultCount');
        const categoryFilters = document.querySelectorAll('[data-category-filter]');
        const collectionFilters = document.querySelectorAll('[data-collection-filter]');

        const sidebarCol = document.getElementById('shopSidebarCol');
        const drawerBackdrop = document.getElementById('shopDrawerBackdrop');
        const drawerBtn = document.getElementById('mobileFilterDrawerBtn');
        const desktopDrawerBtn = document.getElementById('desktopFilterDrawerBtn');
        const drawerClose = document.getElementById('shopDrawerClose');

        const toggleDrawer = (open) => {
            if (!sidebarCol || !drawerBackdrop) return;
            sidebarCol.classList.toggle('is-open', open);
            drawerBackdrop.classList.toggle('is-open', open);
            document.body.style.overflow = open ? 'hidden' : '';
        };

        drawerBtn?.addEventListener('click', () => toggleDrawer(true));
        desktopDrawerBtn?.addEventListener('click', () => toggleDrawer(true));
        drawerClose?.addEventListener('click', () => toggleDrawer(false));
        drawerBackdrop?.addEventListener('click', () => toggleDrawer(false));
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && sidebarCol?.classList.contains('is-open')) {
                toggleDrawer(false);
            }
        });

        const mobileSort = document.querySelector('.filter-mobile .nice-select');
        mobileSort?.addEventListener('click', (event) => {
            if (event.target.closest('.option')) {
                mobileSort.classList.remove('open');
                return;
            }
            mobileSort.classList.toggle('open');
        });
        mobileSort?.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                mobileSort.classList.toggle('open');
            } else if (event.key === 'Escape') {
                mobileSort.classList.remove('open');
            }
        });
        document.addEventListener('click', (event) => {
            if (mobileSort && !mobileSort.contains(event.target)) {
                mobileSort.classList.remove('open');
            }
        });

        if (!loader || !productGrid || !searchInput) {
            return;
        }

        let isLoading = false;
        let isSearching = false;
        let searchTimer;
        let searchRequestId = 0;
        let searchController;
        let observer = null;

        const emptyStateHtml = `
            <div class="col-12">
                <div class="empty-products-wrap">
                    <div class="empty-products-card">
                        <div class="empty-products-icon" aria-hidden="true">
                            <svg width="42" height="42" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M3 7.5C3 6.67 3.67 6 4.5 6H19.5C20.33 6 21 6.67 21 7.5V18.5C21 19.33 20.33 20 19.5 20H4.5C3.67 20 3 19.33 3 18.5V7.5Z" stroke="currentColor" stroke-width="1.6"/>
                                <path d="M8 10H16" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                                <path d="M9 14H15" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                                <path d="M7.5 6L9 3.5H15L16.5 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <h4>No products found</h4>
                        <p>Try a different search term or clear your filters to explore more pieces from our collection.</p>
                        <div class="empty-products-actions">
                            <a href="${emptyStateUrl}" class="empty-products-button">Clear filters</a>
                        </div>
                    </div>
                </div>
            </div>
        `;

        const refreshProducts = async (sortBy = sortSelect?.value || '') => {
            const requestId = ++searchRequestId;
            searchController?.abort();
            searchController = new AbortController();
            isSearching = true;
            observer?.unobserve(loader);

            const url = new URL(window.location.href);
            const searchTerm = searchInput.value.trim();
            if (searchTerm) {
                url.searchParams.set('searchlist', searchTerm);
            } else {
                url.searchParams.delete('searchlist');
            }
            if (sortBy) {
                url.searchParams.set('sortBy', sortBy);
            } else {
                url.searchParams.delete('sortBy');
            }
            url.searchParams.delete('categories[]');
            categoryFilters.forEach((filter) => {
                if (filter.checked) {
                    url.searchParams.append('categories[]', filter.value);
                }
            });
            url.searchParams.delete('collections[]');
            collectionFilters.forEach((filter) => {
                if (filter.checked) {
                    url.searchParams.append('collections[]', filter.value);
                }
            });
            url.searchParams.delete('page');

            try {
                const response = await fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    signal: searchController.signal
                });
                if (!response.ok) {
                    throw new Error('Unable to search products.');
                }

                const data = await response.json();
                if (requestId !== searchRequestId) {
                    return;
                }

                productGrid.innerHTML = data.html || emptyStateHtml;
                if (resultCountEl && typeof data.totalResults !== 'undefined') {
                    resultCountEl.textContent = data.totalResults;
                }
                loader.dataset.nextUrl = data.nextUrl || '';
                loader.hidden = !loader.dataset.nextUrl;
                window.history.replaceState({}, '', url.toString());
                if (loader.dataset.nextUrl) {
                    observer?.observe(loader);
                }
            } catch (error) {
                if (error.name !== 'AbortError') {
                    console.error('Product listing refresh error:', error);
                }
            } finally {
                if (requestId === searchRequestId) {
                    isSearching = false;
                }
            }
        };

        const scheduleSearch = () => {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => refreshProducts(), 300);
        };

        searchInput.addEventListener('input', scheduleSearch);
        categoryFilters.forEach((filter) => {
            filter.addEventListener('change', () => refreshProducts());
        });
        collectionFilters.forEach((filter) => {
            filter.addEventListener('change', () => refreshProducts());
        });
        searchInput.addEventListener('keydown', (event) => {
            if (event.key === 'Enter') {
                event.preventDefault();
                clearTimeout(searchTimer);
                refreshProducts();
            }
        });
        document.getElementById('searchlist-submit')?.addEventListener('click', () => {
            clearTimeout(searchTimer);
            refreshProducts();
        });

        sortSelect?.addEventListener('change', () => refreshProducts(sortSelect.value));
        document.querySelectorAll('.filter-mobile .option').forEach((option) => {
            option.addEventListener('click', () => {
                const sortBy = option.dataset.value || '';
                if (sortSelect) {
                    sortSelect.value = sortBy;
                }
                option.closest('.nice-select')?.querySelector('.current')?.replaceChildren(option.textContent.trim());
                option.closest('ul')?.querySelectorAll('.option').forEach((item) => item.classList.remove('selected', 'focus'));
                option.classList.add('selected', 'focus');
                option.closest('.nice-select')?.classList.remove('open');
                refreshProducts(sortBy);
            });
        });

        observer = new IntersectionObserver(async ([entry]) => {
            const nextUrl = loader.dataset.nextUrl;
            if (!entry.isIntersecting || isLoading || isSearching || !nextUrl) {
                return;
            }

            isLoading = true;
            const requestId = searchRequestId;
            try {
                const response = await fetch(nextUrl, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });
                if (!response.ok) {
                    throw new Error('Unable to load more products.');
                }

                const data = await response.json();
                if (requestId !== searchRequestId) {
                    return;
                }

                productGrid.insertAdjacentHTML('beforeend', data.html || '');
                loader.dataset.nextUrl = data.nextUrl || '';
                if (!loader.dataset.nextUrl) {
                    observer.disconnect();
                    loader.hidden = true;
                }
            } catch (error) {
                observer.unobserve(loader);
                loader.querySelector('span:last-child').textContent = 'Could not load products. Scroll to retry.';
                loader.addEventListener('click', () => observer.observe(loader), { once: true });
            } finally {
                isLoading = false;
            }
        }, { rootMargin: '300px 0px' });

        if (loader.dataset.nextUrl) {
            observer.observe(loader);
        }
    })();
</script>
@endsection
