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
        .rx-catalog{max-width:1160px;margin:0 auto;padding:22px 20px 50px;color:#222;font-family:Arial,Helvetica,sans-serif}
        .rx-catalog *{box-sizing:border-box}
        .rx-catalog-heading{display:flex;align-items:center;justify-content:space-between;margin:0 0 16px}
        .rx-catalog-heading h1{font-size:32px;line-height:1.2;font-weight:700;margin:0;color:#20242a}
        .rx-catalog-layout{display:grid;grid-template-columns:160px minmax(0,1fr);gap:22px;align-items:start}
        .rx-catalog-sidebar{border-right:1px solid #ccc;padding:4px 12px 15px 0}
        .rx-catalog-sidebar h2{font-size:18px;font-weight:700;margin:0 0 14px;color:#222}
        .rx-category-link{display:block;padding:6px 8px;margin:1px 0;color:#73777d;font-size:12px;text-decoration:none;line-height:1.3}
        .rx-category-link:hover{color:#087fbd;text-decoration:underline}
        .rx-category-link.active{color:#087fbd;font-weight:700}
        .rx-catalog-main{min-width:0}
        .rx-catalog-toolbar{display:flex;align-items:center;justify-content:flex-end;gap:0;margin:0 0 17px}
        .rx-catalog-search{display:flex;width:min(100%,540px);height:38px;border:1px solid #bfc3c8;background:#fff}
        .rx-catalog-search:focus-within{border-color:#087fbd;box-shadow:0 0 0 2px #087fbd22}
        .rx-catalog-search input{flex:1;min-width:0;padding:0 12px;border:0;outline:0;background:#fff;color:#222;font-size:14px}
        .rx-catalog-search button{width:42px;border:0;border-left:1px solid #c5c9ce;background:#fff;color:#087fbd;font-size:23px;cursor:pointer}
        .rx-catalog-sort{height:38px;width:185px;margin-left:8px;padding:0 10px;border:1px solid #bfc3c8;background:#fff;color:#30343a;font-size:13px}
        .rx-catalog-sectionline{display:flex;align-items:center;justify-content:space-between;gap:10px;margin:2px 0 9px}
        .rx-catalog-breadcrumb{font-size:13px;color:#333}
        .rx-catalog-results{font-size:11px;color:#777;margin:0 0 12px}
        .rx-catalog-grid{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:9px}
        .rx-catalog-card{position:relative;min-width:0;display:block;padding:6px;border:1px solid #d1d1d1;border-radius:3px;background:#fff;color:inherit;text-decoration:none;box-shadow:0 1px 2px #00000012;transition:border-color .12s,box-shadow .12s}
        .rx-catalog-card:hover{border-color:#087fbd;box-shadow:0 2px 7px #087fbd22;text-decoration:none}
        .rx-catalog-image{display:flex;align-items:center;justify-content:center;width:100%;aspect-ratio:1/1;overflow:hidden;background:#fff}
        .rx-catalog-image img{display:block;width:100%;height:100%;padding:5px;object-fit:contain}
        .rx-catalog-name{margin:7px 1px 5px;overflow:hidden;color:#333;font-size:12px;font-weight:400;line-height:1.25;text-overflow:ellipsis;white-space:nowrap}
        .rx-catalog-price{margin:0 1px 2px;color:#087fbd;font-size:12px;font-weight:700}
        .rx-catalog-badge{position:absolute;top:6px;right:6px;z-index:1;padding:4px 6px;border-radius:2px;background:#087fbd;color:#fff;font-size:10px;font-weight:700}
        .rx-catalog-empty{grid-column:1/-1;padding:55px 15px;border:1px solid #d1d1d1;background:#fff;color:#777;text-align:center}
        .rx-catalog-empty strong{display:block;margin-bottom:6px;color:#333;font-size:17px}
        .rx-catalog-pagination{margin-top:20px}
        .rx-catalog-pagination nav{display:flex;justify-content:center}
        .rx-catalog-pagination svg{width:18px;height:18px}
        .rx-catalog-pagination a{color:#087fbd}
        @media(max-width:1050px){.rx-catalog-grid{grid-template-columns:repeat(4,minmax(0,1fr))}}
        @media(max-width:700px){
            .rx-catalog{padding:16px 12px 35px}
            .rx-catalog-heading h1{font-size:27px}
            .rx-catalog-layout{grid-template-columns:1fr;gap:12px}
            .rx-catalog-sidebar{border-right:0;border-bottom:1px solid #ccc;padding:0 0 9px}
            .rx-catalog-sidebar h2{margin-bottom:6px}
            .rx-category-link{display:inline-block;padding:6px 8px}
            .rx-catalog-toolbar{align-items:stretch;flex-direction:column;gap:8px}
            .rx-catalog-search{width:100%}
            .rx-catalog-sort{width:100%;margin:0}
            .rx-catalog-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:9px}
        }
    </style>yle>

    <main class="rx-catalog">
        <header class="rx-catalog-heading">
            <div>
                <h1>Catalog</h1>
            </div>
        </header>

        <div class="rx-catalog-layout">
            <aside class="rx-catalog-sidebar" aria-label="Marketplace categories">
                <h2>Category</h2>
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
                        <input type="text" name="q" value="{{ $search }}" placeholder="Search" aria-label="Search catalog">
                        @if($filter !== '')<input type="hidden" name="filter" value="{{ $filter }}">@endif
                        <button type="submit" aria-label="Search">⌕</button>
                    </form>
                    <select class="rx-catalog-sort" aria-label="Sort items" onchange="window.location.href=this.value">
                        @foreach(['newest' => 'Recently Added', 'price-low' => 'Price: Low to High', 'price-high' => 'Price: High to Low'] as $value => $label)
                            <option value="{{ url('/shop') }}?{{ http_build_query(array_merge(request()->query(), ['sort' => $value])) }}" {{ $sort === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="rx-catalog-sectionline"><span class="rx-catalog-breadcrumb">{{ $filter !== '' ? ucfirst(str_replace(['-'], ' ', $filter)) : 'Featured' }} &gt; All</span></div>
                <p class="rx-catalog-results">1 - {{ $catalogItems->count() }} of {{ $catalogItems->total() }} Results</p>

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
