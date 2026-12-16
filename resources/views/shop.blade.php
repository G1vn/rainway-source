<x-app-layout>
    <style>
        .rw-catalog-page { max-width: 1240px; margin: 0 auto; padding: 30px 24px 70px; color: #242424; }
        .rw-catalog-title { margin: 0 0 18px; font-size: 29px; line-height: 1.2; font-weight: 500; color: #242424; }
        .rw-catalog-layout { display: grid; grid-template-columns: 250px 185px minmax(0,1fr); gap: 22px; align-items: start; }
        .rw-avatar-preview { position: sticky; top: 24px; }
        .rw-avatar-preview h2 { margin: 0 0 10px; color: #666; font-size: 18px; font-weight: 500; }
        .rw-avatar-card { min-height: 360px; display:flex; align-items:center; justify-content:center; padding: 14px; background:#f5f5f5; border:1px solid #e2e2e2; border-radius:4px; }
        .rw-avatar-card img { display:block; width:100%; max-width:220px; max-height:330px; object-fit:contain; }
        .rw-avatar-empty { color:#777; font-size:13px; text-align:center; }
        .rw-avatar-actions { margin-top:10px; display:flex; gap:8px; }
        .rw-avatar-actions a { flex:1; padding:8px 10px; text-align:center; border:1px solid #c9c9c9; border-radius:3px; color:#444; background:#fff; text-decoration:none; font-size:13px; }
        .rw-avatar-actions a:hover { background:#f5f5f5; }
        .rw-sidebar h2 { margin: 0 0 10px; color: #666; font-size: 18px; font-weight: 500; }
        .rw-category-link { display: block; padding: 5px 0; color: #444; font-size: 13px; line-height: 1.3; text-decoration: none; }
        .rw-category-link:hover, .rw-category-link.active { color: #0875ad; text-decoration: underline; }
        .rw-category-sub { padding-left: 12px; }
        .rw-category-group { margin: 10px 0 3px; color: #333; font-size: 13px; font-weight: 600; }
        .rw-catalog-tools { display:flex; align-items:center; gap: 0; margin: 0 0 24px; }
        .rw-catalog-search { display:flex; width: min(100%, 560px); height: 40px; }
        .rw-catalog-search input { flex:1; min-width:0; border:1px solid #c9c9c9; border-right:0; border-radius: 3px 0 0 3px; padding: 0 12px; color:#333; background:#fff; outline:none; font-size:14px; }
        .rw-catalog-search input:focus { border-color:#0875ad; }
        .rw-catalog-search button { width: 48px; border:1px solid #c9c9c9; border-radius:0 3px 3px 0; background:#f5f5f5; color:#555; font-size:18px; cursor:pointer; }
        .rw-featured-title { margin: 0; padding: 0 0 12px; border-bottom:1px solid #e5e5e5; color:#666; font-size:18px; font-weight:400; }
        .rw-empty-catalog { min-height: 470px; }
        .rw-catalog-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(145px,1fr)); gap:16px; padding-top:18px; }
        .rw-catalog-item { position:relative; min-width:0; border:1px solid #e5e5e5; border-radius:5px; background:#fff; overflow:hidden; text-decoration:none; color:#333; }
        .rw-catalog-item:hover { border-color:#b8cfe0; box-shadow:0 2px 8px #0000000d; }
        .rw-catalog-item-image { height:145px; display:flex; align-items:center; justify-content:center; padding:10px; background:#f7f7f7; }
        .rw-catalog-item-image img { max-width:100%; max-height:125px; object-fit:contain; }
        .rw-catalog-item-name { padding:9px 10px 3px; font-size:13px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
        .rw-catalog-item-price { padding:0 10px 10px; color:#555; font-size:12px; }
        .rw-classic-section { margin-top:34px; }
        .rw-classic-note { margin:10px 0 0; color:#777; font-size:13px; }
        .rw-classic-placeholder { color:#888; font-size:14px; text-align:center; line-height:1.5; }
        .rw-new-badge { position:absolute; top:8px; right:8px; z-index:2; padding:4px 7px; border-radius:3px; background:#0875d1; color:#fff; font-size:10px; font-weight:800; letter-spacing:.4px; }
        @media (max-width: 680px) {
            .rw-catalog-page { padding: 22px 16px 50px; }
            .rw-catalog-layout { grid-template-columns: 1fr; gap: 24px; }
            .rw-avatar-preview { position:static; }
            .rw-avatar-card { min-height:260px; }
            .rw-avatar-card img { max-height:240px; }
            .rw-sidebar { display:grid; grid-template-columns: repeat(2,minmax(0,1fr)); column-gap:18px; }
            .rw-sidebar h2 { grid-column:1/-1; }
            .rw-catalog-tools { margin-bottom:20px; }
            .rw-empty-catalog { min-height: 220px; }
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
            <section class="rw-avatar-preview" aria-label="Avatar preview">
                <h2>Avatar</h2>
                <div class="rw-avatar-card">
                    @if(!empty(Auth::user()->avatar))
                        <img src="data:image/png;base64,{{ base64_encode(Auth::user()->avatar) }}" alt="Your current RONIX avatar">
                    @else
                        <div class="rw-avatar-empty">Your avatar preview will appear here.</div>
                    @endif
                </div>
                <div class="rw-avatar-actions">
                    <a href="{{ route('avatar') }}">Edit Avatar</a>
                    <a href="{{ route('renderavatar') }}">Refresh</a>
                </div>
            </section>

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
                                @if(!empty($item->thumbnail))
                                    <img src="data:image/png;base64,{{ base64_encode($item->thumbnail) }}" alt="{{ $item->name }}">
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
                                        <img loading="lazy" src="https://www.roblox.com/asset-thumbnail/image?assetId={{ $classicItem['id'] }}&width=150&height=150&format=png" alt="{{ $classicItem['name'] }}">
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
</x-app-layout>
