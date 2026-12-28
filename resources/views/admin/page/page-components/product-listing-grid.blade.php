@php
    $props = is_array($component['properties'] ?? null) ? $component['properties'] : [];
    $columns = (string)($props['columns'] ?? '3');
    $perPage = (int)($props['perPage'] ?? 12);
    $showFilter = (string)($props['showFilter'] ?? 'true');
    $defaultCategory = (string)($props['defaultCategory'] ?? 'all');
    $showCarousel = (string)($props['showCarousel'] ?? 'true');
    $descriptionLength = (int)($props['descriptionLength'] ?? 100);
    $showPrice = (string)($props['showPrice'] ?? 'true');
    $showStock = (string)($props['showStock'] ?? 'true');
    $sort = (string)($props['sort'] ?? 'newest');
    $cardStyle = (string)($props['cardStyle'] ?? 'border');
    $primaryColor = (string)($props['primaryColor'] ?? '#3b82f6');
    $bgColor = (string)($props['bgColor'] ?? '#ffffff');
    $padding = (int)($props['padding'] ?? 60);
    $title = (string)($props['title'] ?? '');
    $subtitle = (string)($props['subtitle'] ?? '');

    $categories = collect();
    try {
        $wid = $currentWebsiteId ?? session('current_website_id', 1);
        $categories = \App\Models\TicketCategory::where('website_id', $wid)
            ->orderBy('name')
            ->get();
    } catch (\Throwable $e) {
        $categories = collect();
    }
@endphp
<div class="component-properties">
    <div class="component-settings">
        <h6 class="mb-3">Product Listing Grid Settings</h6>

        <!-- Layout Settings -->
        <div class="mb-3">
            <label class="form-label">Grid Columns</label>
            <select class="form-control component-property" data-property="columns">
                <option value="2" {{ $columns === '2' ? 'selected' : '' }}>2 Columns</option>
                <option value="3" {{ $columns === '3' ? 'selected' : '' }}>3 Columns</option>
                <option value="4" {{ $columns === '4' ? 'selected' : '' }}>4 Columns</option>
            </select>
            <small class="text-muted">Number of product cards per row</small>
        </div>

        <div class="mb-3">
            <label class="form-label">Products Per Page</label>
            <input type="number" class="form-control component-property" data-property="perPage" value="{{ $perPage }}" min="1" max="50">
            <small class="text-muted">Number of products to display</small>
        </div>

        <!-- Filter Settings -->
        <div class="mb-3">
            <label class="form-label">Show Category Filter</label>
            <select class="form-control component-property" data-property="showFilter">
                <option value="true" {{ $showFilter === 'true' || $showFilter === '1' ? 'selected' : '' }}>Yes</option>
                <option value="false" {{ $showFilter === 'false' || $showFilter === '0' ? 'selected' : '' }}>No</option>
            </select>
            <small class="text-muted">Display category tabs at the top</small>
        </div>

        <div class="mb-3">
            <label class="form-label">Default Category</label>
            <select class="form-control component-property" data-property="defaultCategory">
                <option value="all" {{ $defaultCategory === 'all' ? 'selected' : '' }}>All Categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $defaultCategory === (string)$category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <small class="text-muted">Category to show on page load</small>
        </div>

        <!-- Card Display Options -->
        <div class="mb-3">
            <label class="form-label">Show Image Carousel</label>
            <select class="form-control component-property" data-property="showCarousel">
                <option value="true" {{ $showCarousel === 'true' || $showCarousel === '1' ? 'selected' : '' }}>Yes</option>
                <option value="false" {{ $showCarousel === 'false' || $showCarousel === '0' ? 'selected' : '' }}>No</option>
            </select>
            <small class="text-muted">Enable image navigation arrows on cards</small>
        </div>

        <div class="mb-3">
            <label class="form-label">Description Length</label>
            <input type="number" class="form-control component-property" data-property="descriptionLength" value="{{ $descriptionLength }}" min="50" max="500">
            <small class="text-muted">Maximum characters to show in description</small>
        </div>

        <div class="mb-3">
            <label class="form-label">Show Price</label>
            <select class="form-control component-property" data-property="showPrice">
                <option value="true" {{ $showPrice === 'true' || $showPrice === '1' ? 'selected' : '' }}>Yes</option>
                <option value="false" {{ $showPrice === 'false' || $showPrice === '0' ? 'selected' : '' }}>No</option>
            </select>
            <small class="text-muted">Display product price</small>
        </div>

        <div class="mb-3">
            <label class="form-label">Show Stock Status</label>
            <select class="form-control component-property" data-property="showStock">
                <option value="true" {{ $showStock === 'true' || $showStock === '1' ? 'selected' : '' }}>Yes</option>
                <option value="false" {{ $showStock === 'false' || $showStock === '0' ? 'selected' : '' }}>No</option>
            </select>
            <small class="text-muted">Display "In Stock" or "Out of Stock"</small>
        </div>

        <!-- Sorting Options -->
        <div class="mb-3">
            <label class="form-label">Default Sort</label>
            <select class="form-control component-property" data-property="sort">
                <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>Newest First</option>
                <option value="oldest" {{ $sort === 'oldest' ? 'selected' : '' }}>Oldest First</option>
                <option value="price_low" {{ $sort === 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                <option value="price_high" {{ $sort === 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                <option value="name_az" {{ $sort === 'name_az' ? 'selected' : '' }}>Name: A-Z</option>
                <option value="name_za" {{ $sort === 'name_za' ? 'selected' : '' }}>Name: Z-A</option>
            </select>
        </div>

        <!-- Styling Options -->
        <div class="mb-3">
            <label class="form-label">Card Style</label>
            <select class="form-control component-property" data-property="cardStyle">
                <option value="shadow" {{ $cardStyle === 'shadow' ? 'selected' : '' }}>Shadow</option>
                <option value="border" {{ $cardStyle === 'border' ? 'selected' : '' }}>Border</option>
                <option value="minimal" {{ $cardStyle === 'minimal' ? 'selected' : '' }}>Minimal</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Primary Color</label>
            <input type="color" class="form-control component-property" data-property="primaryColor" value="{{ $primaryColor }}">
            <small class="text-muted">Color for buttons and highlights</small>
        </div>

        <div class="mb-3">
            <label class="form-label">Section Background Color</label>
            <input type="color" class="form-control component-property" data-property="bgColor" value="{{ $bgColor }}">
        </div>

        <!-- Section Spacing -->
        <div class="mb-3">
            <label class="form-label">Section Padding (px)</label>
            <input type="number" class="form-control component-property" data-property="padding" value="{{ $padding }}" min="0" max="200">
        </div>

        <!-- Custom Title -->
        <div class="mb-3">
            <label class="form-label">Section Title (Optional)</label>
            <input type="text" class="form-control component-property" data-property="title" value="{{ $title }}" placeholder="e.g., Shop Our Products">
        </div>

        <div class="mb-3">
            <label class="form-label">Section Subtitle (Optional)</label>
            <textarea class="form-control component-property" data-property="subtitle" rows="2" placeholder="Browse our collection">{{ $subtitle }}</textarea>
        </div>
    </div>
</div>
