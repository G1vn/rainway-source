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
            'all' => 'View All Items',
            'featured' => 'Featured',
            'collectibles' => 'Collectibles',
            'clothing' => 'Clothing',
            'body-parts' => 'Body Parts',
            'accessories' => 'Gear',
        ];
    @endphp

    <style>
        .rx-catalog{width:100%;max-width:1000px;margin:22px auto 0;padding:0 12px 48px;color:#222;font-family:Arial,Helvetica,sans-serif}
        .rx-catalog *{box-sizing:border-box}
        .rx-catalog-heading{display:flex;align-items:center;justify-content:space-between;gap:18px;margin:0 0 10px}
        .rx-catalog-heading h1{font-size:32px;line-height:1.2;font-weight:700;margin:0;color:#20242a}
        .rx-catalog-topsearch{display:flex;width:min(540px,62%);height:38px;border:1px solid #bfc3c8;background:#fff}
        .rx-catalog-topsearch input{flex:1;min-width:100px;padding:0 12px;border:0;outline:0;background:#fff;color:#222;font-size:14px}
        .rx-catalog-topsearch select{width:200px;max-width:38%;padding:0 10px;border:0;border-left:1px solid #c5c9ce;background:#fff;color:#30343a;font-size:13px}
        .rx-catalog-topsearch button{width:40px;flex:0 0 40px;border:0;border-left:1px solid #c5c9ce;background:#fff;color:#087fbd;font-size:22px;cursor:pointer}
        .rx-catalog-layout{display:grid;grid-template-columns:160px minmax(0,1fr);gap:12px;align-items:start}
        .rx-catalog-sidebar{border-right:1px solid #ccc;padding:4px 12px 15px 0;min-height:420px}
        .rx-catalog-sidebar h2{font-size:18px;font-weight:700;margin:0 0 14px;color:#222}
        .rx-category-link{display:block;padding:5px 8px;margin:1px 0;color:#73777d;font-size:12px;text-decoration:none;line-height:1.3}
        .rx-category-link:hover{color:#087fbd;text-decoration:underline}
        .rx-category-link.active{color:#087fbd;font-weight:700}
        .rx-category-link.sub{padding-left:19px}
        .rx-category-group{display:flex;align-items:center;justify-content:space-between;margin-top:4px}
        .rx-category-group .rx-category-link{flex:1}
        .rx-category-toggle{padding:4px 7px;color:#777;font-size:17px;line-height:1;text-decoration:none}
        .rx-catalog-main{min-width:0}
        .rx-catalog-sectionline{display:flex;align-items:center;justify-content:space-between;gap:10px;margin:5px 0 10px}
        .rx-catalog-breadcrumb{font-size:13px;color:#333}
        .rx-catalog-results{font-size:11px;color:#777;margin:0 0 12px}
        .rx-catalog-sortline{display:flex;justify-content:flex-end;margin:0 0 10px}
        .rx-catalog-sort{height:35px;width:230px;max-width:100%;padding:0 10px;border:1px solid #bfc3c8;background:#fff;color:#30343a;font-size:13px}
        .rx-catalog-grid{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:8px}
        .rx-catalog-card{position:relative;min-width:0;display:block;padding:6px;border:1px solid #d1d1d1;border-radius:3px;background:#fff;color:inherit;text-decoration:none;box-shadow:0 1px 2px #00000012;transition:border-color .12s,box-shadow .12s}
        .rx-catalog-card:hover{border-color:#087fbd;box-shadow:0 2px 7px #087fbd22;text-decoration:none}
        .rx-catalog-image{display:flex;align-items:center;justify-content:center;width:100%;aspect-ratio:1/1;overflow:hidden;background:#fff}
        .rx-catalog-image img{display:block;width:100%;height:100%;padding:5px;object-fit:contain}
        .rx-catalog-name{margin:7px 1px 5px;overflow:hidden;color:#333;font-size:12px;font-weight:400;line-height:1.25;text-overflow:ellipsis;white-space:nowrap}
        .rx-catalog-creator{margin:0 1px 4px;color:#999;font-size:10px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .rx-catalog-creator strong{color:#087fbd;font-weight:600}
        .rx-catalog-price{margin:0 1px 2px;color:#159c68;font-size:12px;font-weight:700}
        .rx-catalog-badge{position:absolute;top:6px;right:6px;z-index:1;padding:4px 6px;border-radius:2px;background:#087fbd;color:#fff;font-size:10px;font-weight:700}
        .rx-catalog-limited{display:inline-block;margin:0 1px 3px;padding:2px 5px;background:#087fbd;color:#fff;font-size:10px;font-weight:700;line-height:1.1}
        .rx-catalog-empty{grid-column:1/-1;padding:55px 15px;border:1px solid #d1d1d1;background:#fff;color:#777;text-align:center}
        .rx-catalog-empty strong{display:block;margin-bottom:6px;color:#333;font-size:17px}
        .rx-catalog-pagination{margin-top:20px}
        .rx-catalog-pagination nav{display:flex;justify-content:center}
        .rx-catalog-pagination svg{width:18px;height:18px}
        .rx-catalog-pagination a{color:#087fbd}
        @media(max-width:1000px){.rx-catalog-grid{grid-template-columns:repeat(4,minmax(0,1fr))}}
        @media(max-width:700px){
            .rx-catalog{padding:16px 12px 35px}
            .rx-catalog-heading{align-items:stretch;flex-direction:column;gap:10px}
            .rx-catalog-heading h1{font-size:27px}
            .rx-catalog-topsearch{width:100%;max-width:none}
            .rx-catalog-layout{grid-template-columns:1fr;gap:12px}
            .rx-catalog-sidebar{border-right:0;border-bottom:1px solid #ccc;padding:0 0 9px;min-height:0}
            .rx-catalog-sidebar h2{margin-bottom:6px}
            .rx-category-link{display:inline-block;padding:6px 8px}
            .rx-category-link.sub{padding-left:8px}
            .rx-category-toggle{display:none}
            .rx-catalog-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:9px}
        }
    </style>yle>

    <main class="rx-catalog">
        <header class="rx-catalog-heading">
            <h1>Catalog</h1>
            <form class="rx-catalog-topsearch" action="{{ route('shop') }}" method="GET" role="search">
                <input type="text" name="q" value="{{ $search }}" placeholder="Search" aria-label="Search catalog">
                <select aria-label="Catalog category" onchange="window.location.href=this.value">
                    <option value="{{ route('shop') }}" {{ $filter === '' ? 'selected' : '' }}>Featured</option>
                    <option value="{{ route('shop') }}?filter=featured" {{ $filter === 'featured' ? 'selected' : '' }}>Featured</option>
                    <option value="{{ route('shop') }}?filter=collectibles" {{ $filter === 'collectibles' ? 'selected' : '' }}>Collectibles</option>
                    <option value="{{ route('shop') }}?filter=clothing" {{ $filter === 'clothing' ? 'selected' : '' }}>Clothing</option>
                    <option value="{{ route('shop') }}?filter=body-parts" {{ $filter === 'body-parts' ? 'selected' : '' }}>Body Parts</option>
                    <option value="{{ route('shop') }}?filter=accessories" {{ $filter === 'accessories' ? 'selected' : '' }}>Gear</option>
                </select>
                <button type="submit" aria-label="Search">⌕</button>
            </form>
        </header>

        <div class="rx-catalog-layout">
            <aside class="rx-catalog-sidebar" aria-label="Catalog categories">
                <h2>Category</h2>
                <a class="rx-category-link {{ $filter === '' ? 'active' : '' }}" href="{{ route('shop') }}">View All Items</a>
                <div class="rx-category-group">
                    <a class="rx-category-link {{ $filter === 'featured' ? 'active' : '' }}" href="{{ route('shop') }}?filter=featured">Featured</a>
                    <span class="rx-category-toggle" aria-hidden="true">−</span>
                </div>
                <a class="rx-category-link sub {{ $filter === 'featured' ? 'active' : '' }}" href="{{ route('shop') }}?filter=featured">All Featured Items</a>
                <a class="rx-category-link sub {{ $filter === 'accessories' ? 'active' : '' }}" href="{{ route('shop') }}?filter=accessories">Featured Gear</a>
                <a class="rx-category-link sub {{ $filter === 'body-parts' ? 'active' : '' }}" href="{{ route('shop') }}?filter=body-parts">Featured Faces</a>
                <a class="rx-category-link {{ $filter === 'collectibles' ? 'active' : '' }}" href="{{ route('shop') }}?filter=collectibles">Collectibles</a>
                <a class="rx-category-link {{ $filter === 'clothing' ? 'active' : '' }}" href="{{ route('shop') }}?filter=clothing">Clothing</a>
                <a class="rx-category-link {{ $filter === 'body-parts' ? 'active' : '' }}" href="{{ route('shop') }}?filter=body-parts">Body Parts</a>
                <a class="rx-category-link {{ $filter === 'accessories' ? 'active' : '' }}" href="{{ route('shop') }}?filter=accessories">Gear</a>
            </aside>

            <section class="rx-catalog-main">
                <div class="rx-catalog-sectionline">
                    <span class="rx-catalog-breadcrumb">{{ $filter !== '' ? ucfirst(str_replace(['-'], ' ', $filter)) : 'Featured' }} &gt; All</span>
                </div>
                <p class="rx-catalog-results">{{ $catalogItems->firstItem() ?? 0 }} - {{ $catalogItems->lastItem() ?? 0 }} of {{ $catalogItems->total() }} Results</p>
                <div class="rx-catalog-sortline">
                    <select class="rx-catalog-sort" aria-label="Sort items" onchange="window.location.href=this.value">
                        @foreach(['newest' => 'Relevance', 'price-low' => 'Price: Low to High', 'price-high' => 'Price: High to Low'] as $value => $label)
                            <option value="{{ url('/shop') }}?{{ http_build_query(array_merge(request()->query(), ['sort' => $value])) }}" {{ $sort === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="rx-catalog-grid" aria-label="Marketplace items">
                    @forelse($catalogItems as $item)
                        <a class="rx-catalog-card" href="{{ url('/item') }}?id={{ $item->itemid }}">
                            @if(!empty($item->limited))
                                <span class="rx-catalog-limited">LIMITED</span>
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
                            <div class="rx-catalog-creator">By <strong>{{ $item->creator_name ?? 'RONIX' }}</strong> ✓</div>
                            <div class="rx-catalog-price">{{ ($item->currency ?? 'rainbux') === 'robux' ? 'R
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
 : 'RB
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
 }} {{ number_format((int) $item->price) }}</div>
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
