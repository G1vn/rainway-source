<x-app-layout>
    @php
        $filter = request()->query('filter', '');
        $search = trim((string) request()->query('q', ''));
        $sort = request()->query('sort', 'newest');

        $catalogQuery = DB::table('shop');

        if ($search !== '') {
            $catalogQuery->where('name', 'LIKE', '%' . str_replace(['%', '_'], ['\\%', '\\_'], $search) . '%');
        }

        if ($filter === 'clothing') {
            $catalogQuery->whereIn('type', ['shirt', 't-shirt', 'pants']);
        } elseif ($filter === 'body-parts') {
            $catalogQuery->where('type', 'face');
        } elseif ($filter === 'accessories') {
            $catalogQuery->where('type', 'hat');
        } elseif ($filter === 'collectibles') {
            $catalogQuery->where('limited', 1);
        } elseif ($filter === 'featured') {
            $catalogQuery->whereNotNull('published_at');
        }

        if ($sort === 'price-low') {
            $catalogQuery->orderBy('price')->orderByDesc('itemid');
        } elseif ($sort === 'price-high') {
            $catalogQuery->orderByDesc('price')->orderByDesc('itemid');
        } else {
            $catalogQuery->orderByDesc('itemid');
        }

        $catalogItems = $catalogQuery->paginate(30)->withQueryString();
        $catalogCategories = [
            'all' => 'All Items',
            'featured' => 'Featured',
            'collectibles' => 'Collectibles',
            'clothing' => 'Clothing',
            'body-parts' => 'Body Parts',
            'accessories' => 'Accessories',
        ];
    @endphp

    <style>
        .rx-catalog { max-width: 1440px; margin: 0 auto; padding: 26px 28px 56px; color: #191b1f; font-family: Arial, Helvetica, sans-serif; }
        .rx-catalog * { box-sizing: border-box; }
        .rx-catalog-heading { display:flex; align-items:center; justify-content:space-between; gap:18px; margin-bottom:20px; }
        .rx-catalog-heading h1 { margin:0; font-size:30px; line-height:1.2; font-weight:800; letter-spacing:-.7px; }
        .rx-catalog-subtitle { margin:6px 0 0; color:#707780; font-size:14px; }
        .rx-catalog-layout { display:grid; grid-template-columns:205px minmax(0,1fr); gap:26px; align-items:start; }
        .rx-catalog-sidebar { position:sticky; top:18px; padding:16px 12px; background:#fff; border:1px solid #e5e7eb; border-radius:12px; }
        .rx-catalog-sidebar h2 { margin:0 8px 12px; color:#737982; font-size:11px; font-weight:800; letter-spacing:1px; text-transform:uppercase; }
        .rx-category-link { display:flex; align-items:center; gap:10px; min-height:40px; margin:3px 0; padding:0 10px; border-radius:8px; color:#424750; font-size:14px; font-weight:600; text-decoration:none; transition:background .15s,color .15s; }
        .rx-category-link:hover { background:#f2f6fb; color:#1468b3; text-decoration:none; }
        .rx-category-link.active { background:#e8f3ff; color:#0866b5; }
        .rx-category-dot { width:8px; height:8px; border-radius:50%; background:#c5cbd3; flex:none; }
        .rx-category-link.active .rx-category-dot { background:#1685df; }
        .rx-catalog-main { min-width:0; }
        .rx-catalog-toolbar { display:flex; align-items:center; justify-content:space-between; gap:14px; margin-bottom:18px; }
        .rx-catalog-search { display:flex; width:min(100%,520px); min-height:44px; border:1px solid #d8dce2; border-radius:9px; overflow:hidden; background:#fff; }
        .rx-catalog-search:focus-within { border-color:#1685df; box-shadow:0 0 0 3px rgba(22,133,223,.12); }
        .rx-catalog-search input { flex:1; min-width:0; padding:0 14px; border:0; outline:0; color:#222; background:transparent; font-size:14px; }
        .rx-catalog-search button { width:48px; border:0; background:#f1f4f7; color:#343a40; font-size:20px; cursor:pointer; }
        .rx-catalog-sort { min-height:42px; max-width:170px; padding:0 10px; border:1px solid #d8dce2; border-radius:8px; background:#fff; color:#3b4149; font-size:13px; }
        .rx-catalog-results { margin:0 0 12px; color:#737982; font-size:13px; }
        .rx-catalog-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(155px,1fr)); gap:16px; }
        .rx-catalog-card { position:relative; min-width:0; padding:9px; border:1px solid #e5e7eb; border-radius:11px; background:#fff; color:inherit; text-decoration:none; transition:transform .16s,border-color .16s,box-shadow .16s; }
        .rx-catalog-card:hover { transform:translateY(-3px); border-color:#b9d8f3; box-shadow:0 7px 20px rgba(20,50,80,.09); text-decoration:none; }
        .rx-catalog-image { display:flex; align-items:center; justify-content:center; aspect-ratio:1/1; overflow:hidden; border-radius:8px; background:linear-gradient(145deg,#f4f6f8,#e9edf1); }
        .rx-catalog-image img { display:block; width:100%; height:100%; padding:8px; object-fit:contain; }
        .rx-catalog-name { margin:10px 2px 5px; overflow:hidden; color:#252a31; font-size:13px; font-weight:700; line-height:1.35; text-overflow:ellipsis; white-space:nowrap; }
        .rx-catalog-price { margin:0 2px 2px; color:#16834a; font-size:13px; font-weight:700; }
        .rx-catalog-badge { position:absolute; top:15px; left:15px; z-index:1; padding:4px 7px; border-radius:5px; background:#1678c8; color:#fff; font-size:10px; font-weight:800; letter-spacing:.3px; }
        .rx-catalog-empty { grid-column:1/-1; padding:70px 20px; border:1px dashed #d5dbe2; border-radius:12px; background:#fff; color:#737982; text-align:center; }
        .rx-catalog-empty strong { display:block; margin-bottom:6px; color:#303640; font-size:17px; }
        .rx-catalog-pagination { margin-top:22px; }
        .rx-catalog-pagination nav { display:flex; justify-content:center; }
        .rx-catalog-pagination svg { width:18px; height:18px; }
        @media(max-width:760px) {
            .rx-catalog { padding:18px 12px 40px; }
            .rx-catalog-heading { align-items:flex-start; flex-direction:column; margin-bottom:16px; }
            .rx-catalog-heading h1 { font-size:26px; }
            .rx-catalog-layout { grid-template-columns:1fr; gap:14px; }
            .rx-catalog-sidebar { position:static; display:flex; flex-wrap:wrap; gap:4px; padding:10px; }
            .rx-catalog-sidebar h2 { width:100%; margin:2px 7px 5px; }
            .rx-category-link { min-height:34px; margin:0; padding:0 9px; font-size:12px; }
            .rx-category-dot { display:none; }
            .rx-catalog-toolbar { align-items:stretch; flex-direction:column; }
            .rx-catalog-search { width:100%; }
            .rx-catalog-sort { width:100%; max-width:none; }
            .rx-catalog-grid { grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px; }
            .rx-catalog-card { padding:7px; }
        }
    </style>

    <main class="rx-catalog">
        <header class="rx-catalog-heading">
            <div>
                <h1>Marketplace</h1>
                <p class="rx-catalog-subtitle">Discover items and customize your avatar.</p>
            </div>
        </header>

        <div class="rx-catalog-layout">
            <aside class="rx-catalog-sidebar" aria-label="Marketplace categories">
                <h2>Browse</h2>
                @foreach($catalogCategories as $key => $label)
                    <a class="rx-category-link {{ ($filter === $key || ($key === 'all' && $filter === '')) ? 'active' : '' }}"
                       href="{{ url('/shop') }}{{ $key === 'all' ? '' : '?filter=' . $key }}{{ $search !== '' ? ($key === 'all' ? '?' : '&') . 'q=' . urlencode($search) : '' }}">
                        <span class="rx-category-dot"></span>{{ $label }}
                    </a>
                @endforeach
            </aside>

            <section class="rx-catalog-main">
                <div class="rx-catalog-toolbar">
                    <form class="rx-catalog-search" action="{{ route('itemsearch') }}" method="GET" role="search">
                        <input type="text" name="q" value="{{ $search }}" placeholder="Search the marketplace..." aria-label="Search catalog">
                        @if($filter !== '')<input type="hidden" name="filter" value="{{ $filter }}">@endif
                        <button type="submit" aria-label="Search">⌕</button>
                    </form>
                    <select class="rx-catalog-sort" aria-label="Sort items" onchange="window.location.href=this.value">
                        @foreach(['newest' => 'Recently Added', 'price-low' => 'Price: Low to High', 'price-high' => 'Price: High to Low'] as $value => $label)
                            <option value="{{ url('/shop') }}?{{ http_build_query(array_merge(request()->query(), ['sort' => $value])) }}" {{ $sort === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <p class="rx-catalog-results">{{ $catalogItems->total() }} items</p>

                <div class="rx-catalog-grid" aria-label="Marketplace items">
                    @forelse($catalogItems as $item)
                        <a class="rx-catalog-card" href="{{ url('/item') }}?id={{ $item->itemid }}">
                            @if(!empty($item->limited))
                                <span class="rx-catalog-badge">LIMITED</span>
                            @elseif(!empty($item->published_at) && \Carbon\Carbon::parse($item->published_at)->greaterThanOrEqualTo(now()->subDays(30)))
                                <span class="rx-catalog-badge">NEW</span>
                            @endif
                            <div class="rx-catalog-image">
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
                                            }
                                        }
                                    }
                                    if (!empty($item->robloxid) && ctype_digit((string) $item->robloxid)) {
                                        $thumbnailSrc = route('roblox.thumbnail', ['assetId' => $item->robloxid]);
                                    }
                                @endphp
                                @if($thumbnailSrc !== '')
                                    <img src="{{ $thumbnailSrc }}" alt="{{ $item->name }}" loading="lazy">
                                @endif
                            </div>
                            <div class="rx-catalog-name" title="{{ $item->name }}">{{ $item->name }}</div>
                            <div class="rx-catalog-price">{{ ($item->currency ?? 'rainbux') === 'robux' ? 'R$' : 'RB$' }} {{ number_format((int) $item->price) }}</div>
                        </a>
                    @empty
                        <div class="rx-catalog-empty">
                            <strong>No items found</strong>
                            Try another search or choose a different category.
                        </div>
                    @endforelse
                </div>

                @if($catalogItems->hasPages())
                    <div class="rx-catalog-pagination">{{ $catalogItems->links() }}</div>
                @endif
            </section>
        </div>
    </main>
</x-app-layout>
