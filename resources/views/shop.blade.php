@php
    $filter = request()->query('filter', '');
    if ($filter === 'clothing') {
        $items = DB::table('shop')
            ->whereIn('type', ['shirt', 't-shirt', 'pants'])
            ->orderByDesc('itemid')
            ->paginate(16);
    } elseif (in_array($filter, ['hat', 'face', 'shirt', 't-shirt', 'pants'], true)) {
        $items = DB::table('shop')->where('type', $filter)->orderByDesc('itemid')->paginate(16);
    } else {
        $items = DB::table('shop')->orderByDesc('itemid')->paginate(16);
    }

    if (session('itemsearched') === 'true') {
        $searchedItems = session('itemdata');
        if ($searchedItems instanceof \Illuminate\Pagination\LengthAwarePaginator) {
            $items = $searchedItems;
        } else {
            $items = collect();
        }
        session(['itemsearched' => 'false']);
    }
@endphp

<x-app-layout>
    <style>
        .rw-catalog { max-width: 1320px; margin: 0 auto; padding: 34px 22px 70px; color: #172033; }
        .rw-hero { position: relative; overflow: hidden; border-radius: 22px; padding: 38px 42px; color: white; background: linear-gradient(115deg,#101a32 0%,#174a76 58%,#0875ad 100%); box-shadow: 0 16px 38px rgba(17,45,78,.16); }
        .rw-hero:after { content: ""; position: absolute; width: 290px; height: 290px; border: 1px solid rgba(255,255,255,.14); border-radius: 50%; right: 7%; top: -115px; box-shadow: 0 0 0 34px rgba(255,255,255,.035),0 0 0 70px rgba(255,255,255,.025); }
        .rw-hero h1 { font-size: clamp(30px,4vw,44px); font-weight: 800; letter-spacing: -1.4px; margin: 0 0 8px; }
        .rw-hero p { margin: 0; color: rgba(255,255,255,.78); font-size: 15px; }
        .rw-search { display: flex; gap: 10px; max-width: 620px; margin-top: 26px; position: relative; z-index: 1; }
        .rw-search input { min-width: 0; flex: 1; border: 1px solid rgba(255,255,255,.22); border-radius: 11px; padding: 13px 15px; outline: none; background: rgba(255,255,255,.96); color: #172033; }
        .rw-search button { border: 0; border-radius: 11px; padding: 0 22px; font-weight: 700; color: #12304b; background: #fff; }
        .rw-section-head { display:flex; align-items:end; justify-content:space-between; gap:15px; margin: 34px 0 17px; }
        .rw-section-head h2 { font-size: 23px; font-weight: 800; margin:0; letter-spacing:-.5px; }
        .rw-section-head span { color:#7b8798; font-size:13px; }
        .rw-categories { display:flex; flex-wrap:wrap; gap:9px; margin: 22px 0 30px; }
        .rw-chip { display:inline-flex; align-items:center; padding:9px 16px; border:1px solid #e5eaf1; border-radius:999px; color:#536174; background:#fff; font-size:13px; font-weight:700; text-decoration:none; transition:.18s ease; }
        .rw-chip:hover,.rw-chip.active { color:#fff; background:#0875ad; border-color:#0875ad; text-decoration:none; }
        .rw-grid { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:18px; }
        .rw-item { min-width:0; overflow:hidden; border:1px solid #e8edf3; border-radius:16px; background:#fff; transition:transform .18s ease,box-shadow .18s ease; }
        .rw-item:hover { transform:translateY(-4px); box-shadow:0 13px 28px rgba(25,48,78,.10); }
        .rw-item-image { position:relative; display:flex; align-items:center; justify-content:center; height:190px; padding:14px; background:linear-gradient(145deg,#f5f8fc,#edf2f8); }
        .rw-item-image img { width:100%; height:100%; object-fit:contain; }
        .rw-limited { position:absolute; top:12px; left:12px; padding:5px 9px; border-radius:7px; color:#a52d3a; background:#ffe9ec; font-size:10px; font-weight:800; letter-spacing:.5px; text-transform:uppercase; }
        .rw-item-info { padding:14px 15px 16px; }
        .rw-item-name { display:block; overflow:hidden; color:#172033; font-size:14px; font-weight:800; text-overflow:ellipsis; white-space:nowrap; text-decoration:none; }
        .rw-item-name:hover { color:#0875ad; text-decoration:none; }
        .rw-item-type { margin-top:4px; color:#8994a4; font-size:12px; text-transform:capitalize; }
        .rw-item-bottom { display:flex; align-items:center; justify-content:space-between; gap:8px; margin-top:14px; }
        .rw-price { color:#0875ad; font-size:15px; font-weight:900; }
        .rw-view { color:#718096; font-size:11px; font-weight:700; }
        .rw-empty { padding:50px 20px; border:1px dashed #d8e1eb; border-radius:16px; text-align:center; background:#fff; color:#748195; }
        .rw-empty strong { display:block; color:#26364a; font-size:17px; margin-bottom:5px; }
        .rw-pagination { margin-top:28px; display:flex; justify-content:center; }
        @@media (max-width: 900px) { .rw-grid { grid-template-columns:repeat(3,minmax(0,1fr)); } }
        @@media (max-width: 640px) { .rw-catalog { padding:22px 14px 50px; } .rw-hero { padding:27px 22px; } .rw-grid { grid-template-columns:repeat(2,minmax(0,1fr)); gap:11px; } .rw-item-image { height:150px; } .rw-search { gap:7px; } .rw-search button { padding:0 14px; } }
    </style>

    <main class="rw-catalog">
        <section class="rw-hero">
            <h1>Discover the Catalog</h1>
            <p>Find your next look. Browse accessories, faces, and clothing for your avatar.</p>
            <form class="rw-search" action="/itemsearch" method="GET" role="search">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search the catalog..." aria-label="Search the catalog">
                @if($filter !== '')<input type="hidden" name="filter" value="{{ $filter }}">@endif
                <button type="submit">Search</button>
            </form>
        </section>

        <nav class="rw-categories" aria-label="Catalog categories">
            <a class="rw-chip {{ $filter === '' ? 'active' : '' }}" href="/shop">All items</a>
            <a class="rw-chip {{ $filter === 'hat' ? 'active' : '' }}" href="/shop?filter=hat">Hats</a>
            <a class="rw-chip {{ $filter === 'face' ? 'active' : '' }}" href="/shop?filter=face">Faces</a>
            <a class="rw-chip {{ $filter === 'clothing' ? 'active' : '' }}" href="/shop?filter=clothing">Clothing</a>
            <a class="rw-chip {{ $filter === 'shirt' ? 'active' : '' }}" href="/shop?filter=shirt">Shirts</a>
            <a class="rw-chip {{ $filter === 't-shirt' ? 'active' : '' }}" href="/shop?filter=t-shirt">T-Shirts</a>
            <a class="rw-chip {{ $filter === 'pants' ? 'active' : '' }}" href="/shop?filter=pants">Pants</a>
        </nav>

        <div class="rw-section-head">
            <h2>{{ $filter === '' ? 'All items' : ucfirst($filter) }}</h2>
            <span>{{ $items->count() }} shown</span>
        </div>

        @if($items->count() > 0)
            <section class="rw-grid">
                @foreach($items as $data)
                    <article class="rw-item">
                        <a class="rw-item-image" href="/item?id={{ $data->itemid }}">
                            @if(!empty($data->limited))
                                <span class="rw-limited">Limited</span>
                            @endif
                            <img src="{{ $data->thumbnail }}" alt="{{ $data->name }}" loading="lazy">
                        </a>
                        <div class="rw-item-info">
                            <a class="rw-item-name" href="/item?id={{ $data->itemid }}">{{ $data->name }}</a>
                            <div class="rw-item-type">{{ $data->category ?? $data->type }}</div>
                            <div class="rw-item-bottom">
                                <span class="rw-price">R$ {{ number_format((int) $data->price) }}</span>
                                <span class="rw-view">VIEW ITEM →</span>
                            </div>
                            @if(!empty($data->limited) && isset($data->copies_remaining))
                                <div style="margin-top:7px;color:#9b5360;font-size:11px;font-weight:700">{{ (int) $data->copies_remaining }} remaining</div>
                            @endif
                        </div>
                    </article>
                @endforeach
            </section>
            <div class="rw-pagination">{{ $items->links() }}</div>
        @else
            <div class="rw-empty">
                <strong>No items found</strong>
                Try another search or choose a different category.
            </div>
        @endif
    </main>
</x-app-layout>
