<x-app-layout>
    <style>
        .rw-catalog-page { max-width: 1280px; margin: 0 auto; padding: 22px 20px 60px; color: #333; font-family: Arial, Helvetica, sans-serif; }
        .rw-catalog-title { margin:0 0 10px; padding:0; background:transparent; border:0; color:#333; font-size:24px; line-height:1.25; font-weight:400; }
        .rw-catalog-layout { display:grid; grid-template-columns:180px minmax(0,1fr); gap:14px; align-items:start; }
        .rw-avatar-preview { display:none; }
        .rw-avatar-preview h2, .rw-sidebar h2 { margin: 0; padding: 8px 10px; background: #e8f1f8; border: 1px solid #c6d8e7; color: #2c5878; font-size: 15px; font-weight: 700; }
        .rw-avatar-card { min-height: 310px; display:flex; align-items:center; justify-content:center; padding: 10px; background:#fff; border:1px solid #c9d6df; border-top:0; border-radius:0; }
        .rw-avatar-card img { display:block; width:100%; max-width:180px; max-height:285px; object-fit:contain; }
        .rw-avatar-empty { color:#777; font-size:12px; text-align:center; }
        .rw-avatar-actions { margin-top:8px; display:flex; gap:5px; }
        .rw-avatar-actions a { flex:1; padding:7px 5px; text-align:center; border:1px solid #9db8cc; border-radius:0; color:#17689a; background:#f4f8fb; text-decoration:none; font-size:12px; }
        .rw-avatar-actions a:hover { background:#e5f1f9; text-decoration:underline; }
        .rw-sidebar { border:1px solid #c9d6df; background:#fff; padding-bottom:8px; }
        .rw-sidebar h2 { border:0; border-bottom:1px solid #c9d6df; }
        .rw-category-link { display: block; padding: 5px 10px; color: #17689a; font-size: 12px; line-height: 1.3; text-decoration: none; }
        .rw-category-link:hover, .rw-category-link.active { color: #124c70; text-decoration: underline; background:#f0f6fa; }
        .rw-category-sub { padding-left: 10px; }
        .rw-category-group { margin: 9px 10px 2px; padding-bottom:3px; border-bottom:1px solid #e5edf2; color:#555; font-size:12px; font-weight:700; }
        .rw-catalog-tools { display:flex; align-items:center; justify-content:flex-end; gap:0; margin:0 0 8px; padding:0; background:transparent; border:0; }
        .rw-catalog-search { display:flex; width: min(100%, 560px); height: 32px; }
        .rw-catalog-search input { flex:1; min-width:0; border:1px solid #aebfcb; border-right:0; border-radius:0; padding: 0 9px; color:#333; background:#fff; outline:none; font-size:13px; }
        .rw-catalog-search input:focus { border-color:#4386b1; }
        .rw-catalog-search button { width: 42px; border:1px solid #aebfcb; border-radius:0; background:#e7eff5; color:#28668e; font-size:17px; cursor:pointer; }
        .rw-featured-title { margin:0; padding:7px 9px; border:0; border-bottom:1px solid #c7d5df; background:#f0f0f0; color:#444; font-size:15px; font-weight:700; }
        .rw-empty-catalog { min-height: 400px; }
        .rw-catalog-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(118px,1fr)); gap:4px; padding:8px; border:0; background:#eee; }
        .rw-catalog-item { position:relative; min-width:0; margin:0; padding:5px; border:1px solid #d4d4d4; border-radius:0; background:#fff; overflow:hidden; text-decoration:none; color:#17689a; }
        .rw-catalog-item:hover { border-color:#b6cbd9; background:#f5f9fc; box-shadow:none; text-decoration:underline; }
        .rw-catalog-item-image { height:112px; display:flex; align-items:center; justify-content:center; padding:4px; background:#fff; }
        .rw-catalog-item-image img { display:block; max-width:100%; max-height:106px; object-fit:contain; }
        .rw-catalog-item-name { padding:5px 3px 2px; color:#17689a; font-size:11px; text-align:left; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
        .rw-catalog-item-price { padding:0 3px 5px; color:#25804a; font-size:11px; text-align:left; }
        .rw-classic-section { margin-top:22px; }
        .rw-classic-note { margin:8px 0 0; color:#666; font-size:12px; }
        .rw-classic-placeholder { color:#888; font-size:13px; text-align:center; line-height:1.5; }
        .rw-new-badge { position:absolute; top:5px; right:5px; z-index:2; padding:3px 5px; border-radius:0; background:#2878aa; color:#fff; font-size:9px; font-weight:700; letter-spacing:.2px; }
        @media (max-width: 760px) {
            .rw-catalog-page { padding: 16px 10px 40px; }
            .rw-catalog-layout { grid-template-columns:1fr; gap:12px; }
            .rw-avatar-preview { display:none; }
            .rw-avatar-card { min-height:220px; }
            .rw-avatar-card img { max-height:200px; }
            .rw-sidebar { display:grid; grid-template-columns: repeat(2,minmax(0,1fr)); column-gap:8px; }
            .rw-sidebar h2 { grid-column:1/-1; }
            .rw-catalog-tools { margin-bottom:12px; }
            .rw-empty-catalog { min-height: 180px; }
            .rw-catalog-grid { grid-template-columns:repeat(auto-fill,minmax(105px,1fr)); padding:5px; }
        }
    </style>

    @php
        $filter = request()->query('filter', '');
        $catalogItems = DB::table('shop')->where('onsale', 1)->where('currency', 'robux')->orderByDesc('itemid')->get();
        $categories = [
            ['label' => 'View All Items', 'filter' => ''],
            ['label' => 'Featured', 'filter' => ''],
            ['label' => 'Collectibles', 'filter' => ''],
            ['label' => 'Clothing', 'filter' => 'clothing'],
            ['label' => 'Body Parts', 'filter' => ''],
            ['label' => 'Gear', 'filter' => ''],
            ['label' => 'Accessories', 'filter' => 'hat'],
        ];
    @endphp

    <main class="rw-catalog-page">
        <h1 class="rw-catalog-title">Catalog</h1>

        <div class="rw-catalog-layout">
            <aside class="rw-sidebar" aria-label="Catalog categories">
                <h2>Category</h2>
                <a class="rw-category-link {{ $filter === '' ? 'active' : '' }}" href="/shop">View All Items</a>
                <div class="rw-category-group">Featured</div>
                <div class="rw-category-sub">
                    <a class="rw-category-link" href="/shop">All Featured Items</a>
                    <a class="rw-category-link" href="/shop?filter=hat">Featured Accessories</a>
                    <a class="rw-category-link" href="/shop?filter=face">Featured Faces</a>
                    <a class="rw-category-link" href="/shop?filter=clothing">Featured Clothing</a>
                </div>
                <div class="rw-category-group">Collectibles</div>
                <a class="rw-category-link" href="/shop?filter=clothing">Clothing</a>
                <a class="rw-category-link" href="/shop?filter=clothing">Body Parts</a>
                <a class="rw-category-link" href="/shop?filter=hat">Gear</a>
                <a class="rw-category-link" href="/shop?filter=hat">Accessories</a>
            </aside>

            <section class="rw-catalog-main">
                <div class="rw-catalog-tools">
                    <form class="rw-catalog-search" action="/itemsearch" method="GET" role="search">
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search" aria-label="Search catalog">
                        @if($filter !== '')<input type="hidden" name="filter" value="{{ $filter }}">@endif
                        <button type="submit" aria-label="Search">⌕</button>
                    </form>
                </div>
                <h2 class="rw-featured-title">Featured Items on RONIX</h2>
                <div class="rw-catalog-grid" aria-label="Catalog items">
                    @forelse($catalogItems as $item)
                        <a class="rw-catalog-item" href="/item?id={{ $item->itemid }}">
                            @if(!empty($item->published_at) && \Carbon\Carbon::parse($item->published_at)->greaterThanOrEqualTo(now()->subDays(30)))
                                <span class="rw-new-badge">NEW</span>
                            @endif
                            <div class="rw-catalog-item-image">
                                @php
                                    $thumbnailValue = $item->thumbnail ?? '';
                                    $thumbnailSrc = '';
                                    if (is_string($thumbnailValue) && $thumbnailValue !== '') {
                                        if (\Illuminate\Support\Str::startsWith($thumbnailValue, ['http://', 'https://', '//', 'data:image/', '/storage/'])) {
                                            $thumbnailSrc = $thumbnailValue;
                                        } else {
                                            $imageInfo = @getimagesizefromstring($thumbnailValue);
                                            if ($imageInfo !== false && !empty($imageInfo['mime'])) {
                                                $thumbnailSrc = 'data:' . $imageInfo['mime'] . ';base64,' . base64_encode($thumbnailValue);
                                            } elseif (!empty($item->robloxid)) {
                                                $thumbnailSrc = 'https://renderservice.rainway.xyz/thumbnail.php?id=' . urlencode($item->robloxid);
                                            }
                                        }
                                    }
                                @endphp
                                @if($thumbnailSrc !== '')
                                    <img src="{{ $thumbnailSrc }}" data-roblox-asset-id="{{ $item->robloxid }}" alt="{{ $item->name }}" loading="lazy" onerror="this.onerror=null;this.src='https://www.roblox.com/asset-thumbnail/image?assetId={{ urlencode($item->robloxid) }}&width=150&height=150&format=png';">
                                @elseif(!empty($item->robloxid))
                                    <img src="https://renderservice.rainway.xyz/thumbnail.php?id={{ urlencode($item->robloxid) }}" data-roblox-asset-id="{{ $item->robloxid }}" alt="{{ $item->name }}" loading="lazy" onerror="this.onerror=null;this.src='https://www.roblox.com/asset-thumbnail/image?assetId={{ urlencode($item->robloxid) }}&width=150&height=150&format=png';">
                                @endif
                            </div>
                            <div class="rw-catalog-item-name">{{ $item->name }}</div>
                            <div class="rw-catalog-item-price">R$ {{ number_format((int) $item->price) }}</div>
                        </a>
                    @empty
                        <div class="rw-empty-catalog"></div>
                    @endforelse
                </div>

                @php
                    $classicItems = [
                        ['name'=>'Man','id'=>null,'type'=>'Body'],
                        ['name'=>'ROBLOX Boy','id'=>null,'type'=>'Body'],
                        ['name'=>'Woman','id'=>null,'type'=>'Body'],
                        ['name'=>'ROBLOX Girl','id'=>null,'type'=>'Body'],
                        ['name'=>'Man Face','id'=>86487700,'type'=>'Face'],
                        ['name'=>'Woman Face','id'=>86487766,'type'=>'Face'],
                        ['name'=>'Brown Hair','id'=>62234425,'type'=>'Hair'],
                        ['name'=>'Pal Hair','id'=>63690008,'type'=>'Hair'],
                        ['name'=>'Brown Charmer Hair','id'=>376548738,'type'=>'Hair'],
                        ['name'=>'Blonde Spiked Hair','id'=>376524487,'type'=>'Hair'],
                        ['name'=>'Chestnut Bun','id'=>62724852,'type'=>'Hair'],
                        ['name'=>'Black Ponytail','id'=>376527350,'type'=>'Hair'],
                        ['name'=>'Lavender Updo','id'=>451220849,'type'=>'Hair'],
                        ['name'=>'Straight Blonde Hair','id'=>376526888,'type'=>'Hair'],
                        ['name'=>'Black Jeans with Sneakers','id'=>382538503,'type'=>'Pants'],
                        ['name'=>'Guitar Tee with Black Jacket','id'=>382538295,'type'=>'Shirt'],
                        ['name'=>'Green Jersey','id'=>382538059,'type'=>'Shirt'],
                        ['name'=>'Jean Shorts with White Shoes','id'=>382537950,'type'=>'Pants'],
                        ['name'=>'Stylish Aviators','id'=>376526673,'type'=>'Accessory'],
                        ['name'=>'Dark Green Jeans','id'=>144076760,'type'=>'Pants'],
                        ['name'=>'Blue and Black Motorcycle Shirt','id'=>144076358,'type'=>'Shirt'],
                        ['name'=>'Grey Striped Shirt with Denim Jacket','id'=>144076436,'type'=>'Shirt'],
                        ['name'=>'Pink Jeans','id'=>144076512,'type'=>'Pants'],
                        ['name'=>'Bloxxer','id'=>null,'type'=>'Classic T-Shirt'],
                    ];
                @endphp
                <section class="rw-classic-section" aria-label="Classic Roblox items">
                    <h2 class="rw-featured-title">Classic Roblox Free Items</h2>
                    <p class="rw-classic-note">Classic items for boys and girls. No limiteds or animated faces.</p>
                    <div class="rw-catalog-grid">
                        @foreach($classicItems as $classicItem)
                            <a class="rw-catalog-item" href="{{ !empty($classicItem['id']) ? 'https://www.roblox.com/catalog/' . $classicItem['id'] : 'https://www.roblox.com/catalog?Keyword=' . urlencode($classicItem['name']) }}" target="_blank" rel="noopener noreferrer">
                                <div class="rw-catalog-item-image">
                                    @if(!empty($classicItem['id']))
                                        <img loading="lazy" data-roblox-asset-id="{{ $classicItem['id'] }}" src="https://www.roblox.com/asset-thumbnail/image?assetId={{ $classicItem['id'] }}&width=150&height=150&format=png" alt="{{ $classicItem['name'] }}" onerror="this.onerror=null;this.src='https://renderservice.rainway.xyz/thumbnail.php?id={{ $classicItem['id'] }}';">
                                    @else
                                        <span class="rw-classic-placeholder">Classic<br>Roblox</span>
                                    @endif
                                </div>
                                <div class="rw-catalog-item-name">{{ $classicItem['name'] }}</div>
                                <div class="rw-catalog-item-price">{{ $classicItem['type'] }} · Free</div>
                            </a>
                        @endforeach
                    </div>
                </section>
            </section>
        </div>
    </main>

    <script>
        // Resolve item thumbnails through Roblox's current thumbnail API.
        document.addEventListener('DOMContentLoaded', async () => {
            const images = Array.from(document.querySelectorAll('img[data-roblox-asset-id]'));
            const ids = [...new Set(images.map(img => img.dataset.robloxAssetId).filter(id => /^\\d+$/.test(id)))];

            for (let start = 0; start < ids.length; start += 50) {
                const batch = ids.slice(start, start + 50);
                try {
                    const params = new URLSearchParams({
                        assetIds: batch.join(','),
                        returnPolicy: 'PlaceHolder',
                        size: '150x150',
                        format: 'Png',
                        isCircular: 'false'
                    });
                    const response = await fetch('https://thumbnails.roblox.com/v1/assets?' + params.toString());
                    if (!response.ok) continue;
                    const result = await response.json();
                    (result.data || []).forEach(item => {
                        if (!item.imageUrl) return;
                        images
                            .filter(img => img.dataset.robloxAssetId === String(item.targetId))
                            .forEach(img => { img.src = item.imageUrl; });
                    });
                } catch (error) {
                    console.warn('RONIX catalog thumbnail lookup failed.', error);
                }
            }
        });
    </script>

</x-app-layout>
