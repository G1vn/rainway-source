<x-app-layout>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Avatar') }}
        </h2>
    </x-slot>
        
    
    <div class="py-12">
        @if (session('avatar_error'))
            <div class="alert alert-danger" role="alert">{{ session('avatar_error') }}</div>
        @endif
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <?php 
                $itemerror = false;
                if(isset($_GET["error"]))
                    $itemerror = $_GET["error"];
            ?>

            @if($itemerror)
            <div style="margin-top:10px;" class="alert alert-danger" role="alert">
                Wearing too many items of this type!
            </div>
            @endif
            
            <div class="avatar-editor-heading"><h1>Avatar Editor</h1><div style="display:flex;align-items:center;gap:12px"><p>Explore the catalog to find more clothes!</p><a href="/shop">Get More</a></div></div>
            <div class="col d-flex justify-content py-12">
                <div class="card" style="width:360px;min-width:320px;overflow:hidden;">
                    <div class="card-header" style="background:#0875ad;color:#fff;font-weight:600;">Your RONIX Avatar</div>
                    <iframe
                        src="{{ route('avatar3d') }}"
                        title="Interactive 3D RONIX avatar"
                        loading="eager"
                        style="display:block;width:100%;height:352px;border:0;background:#c5a078;"
                        allow="fullscreen">
                    </iframe>
                </div>
                <div class="card" style="width:60rem;">
                    <div class="col d-flex justify-content py-12">
                    <nav class="avatar-tabs" aria-label="Avatar categories">
                        <a class="avatar-tab {{ !request()->has('filter') ? 'active' : '' }}" href="/avatar">Recent</a>
                        <div class="avatar-tab-menu">
                            <a class="avatar-tab {{ request('filter') === 'clothing' ? 'active' : '' }}" href="/avatar?filter=clothing">Clothing <span class="avatar-chevron">⌄</span></a>
                            <div class="avatar-menu">
                                <a href="/avatar?filter=shirt">Shirts</a>
                                <a href="/avatar?filter=t-shirt">T-Shirts</a>
                                <a href="/avatar?filter=pants">Pants</a>
                            </div>
                        </div>
                        <div class="avatar-tab-menu">
                            <a class="avatar-tab" href="/avatar?filter=body">Body <span class="avatar-chevron">⌄</span></a>
                            <div class="avatar-menu">
                                <a href="/avatar?filter=face">Faces</a>
                                <a href="/avatar?filter=hat">Hats</a>
                                <a href="/avatar?filter=bundle">Bundles</a>
                            </div>
                        </div>
                        <a class="avatar-tab" href="/avatar?filter=animations">Animations</a>
                        <a class="avatar-tab" href="/avatar?filter=outfits">Outfits</a>
                    </nav>
                    <div class="container">
                    <form action="/avatarsearch" method="GET" role="search">
                        <div class="input-group">
                            <input type="text" class="form-control" name="q"
                                placeholder="Search for an item"> <span class="input-group-btn">
                            <button style="position: relative; left:5px;" type="submit" class="btn btn-primary">
                                Search
                            </button>
                            </span>
                            <?php if(isset($_GET['filter'])){ ?>
                                <input type="hidden" class="form-control" name="filter" id="filter" value="<?php echo $_GET['filter']; ?>">
                            <?php } ?>
                        </div>
                    </form>
 
                    <?php
                        $userid = Auth::id();
                        $filterquery = (string) request()->query('filter', '');
                        $filterset = $filterquery !== '';
                        $searchQuery = trim((string) request()->query('q', ''));

                        // Always read the live inventory table. Do not replace it with
                        // search results saved in the session; those can contain deleted items.
                        $inventoryQuery = DB::table('owneditems')->where('user', $userid);

                        if ($filterquery === 'clothing') {
                            $inventoryQuery->where(function ($query) {
                                $query->where('type', 'shirt')
                                    ->orWhere('type', 't-shirt')
                                    ->orWhere('type', 'pants');
                            });
                        } elseif ($filterset) {
                            $inventoryQuery->where('type', $filterquery);
                        }

                        if ($searchQuery !== '') {
                            $inventoryQuery->where('itemname', 'LIKE', '%' . $searchQuery . '%');
                        }

                        $items = $inventoryQuery->orderBy('itemname')->paginate(20);
                        $items->appends(request()->query());
                    ?>

                        @if ($items->isNotEmpty())
                        {{-- Pagination --}}
                        <div class="d-flex justify-content-center" style="margin-top:25px;">
                            {!! $items->onEachSide(2)->links() !!}
                        </div>
                        <div class="avatar-inventory-grid">
                            @foreach($items as $data)
                                <?php
                                    $itemid = $data->itemid;
                                    $thumbnail = DB::table('shop')->where('itemid', $itemid)->value('thumbnail');
                                    $wearing = DB::table('owneditems')->where('user', $userid)->where('itemid', $itemid)->value('wearing');
                                ?>
                                <div class="card avatar-inventory-card {{ ((int) $wearing === 1) ? 'avatar-item-wearing' : '' }}">
                                    <a href="/item?id={{ $data->itemid }}">
                                        <img class="card-img-top" src="<?php echo $thumbnail; ?>" alt="{{ $data->itemname }}">
                                    </a>
                                    <form class="avatar-item-toggle-form" action="/wearitem" method="POST">
                                        {{ csrf_field() }}
                                        <input type="hidden" name="id" value="{{ $data->itemid }}">
                                        <button type="submit"
                                            class="avatar-item-toggle-hitbox"
                                            aria-label="{{ ((int) $wearing === 1) ? 'Remove item from avatar' : 'Wear item' }}"
                                            title="{{ ((int) $wearing === 1) ? 'Remove item from avatar' : 'Wear item' }}"></button>
                                    </form>
                                    @if ((int) $wearing === 1)<span class="avatar-wearing-corner" aria-label="Equipped"></span>@endif
                                    <div class="card-body">
                                        <a href="/item?id={{ $data->itemid }}">
                                            <h5 class="card-title font-weight-bold">{{ $data->itemname }}</h5>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        @else
                            <div class="py-12">
                                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                        <div class="p-6 bg-white border-b border-gray-200">
                                            Items not found.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        </div>
                    </div>
            </div>

<style>
.avatar-inventory-grid {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 10px;
    align-items: stretch;
    margin-top: 18px;
}
.avatar-inventory-card {
    position: relative;
    width: 100%;
    min-width: 0;
    height: 13rem;
    overflow: hidden;
}
.avatar-inventory-card .card-img-top {
    display: block;
    width: 100%;
    height: 125px;
    object-fit: contain;
}
.avatar-inventory-card .card-body {
    min-width: 0;
    padding: 12px;
}
.avatar-inventory-card .card-title {
    overflow-wrap: anywhere;
}
@media (max-width: 1100px) {
    .avatar-inventory-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); }
}
@media (max-width: 760px) {
    .avatar-inventory-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
}
.btn-square-sm {
width: 50px !important;
max-width: 100% !important;
max-height: 100% !important;
height: 50px !important;
text-align: center;
padding: 0px;
font-size:7px;
}
</style>
            <!-- Modal -->
            <div class="modal fade" id="bodycolors" tabindex="-1" aria-labelledby="bodycolorsLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="bodycolorsLabel">Body Colors Editor</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                    <script> var num = 0, bodypart = ""; </script>
                    <div class="modal-body">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="flexRadioDefault" id="all" onclick="bodypart='all';">
                                <label class="form-check-label" for="all">
                                    All
                                </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="flexRadioDefault" id="head" onclick="bodypart='Head';">
                                <label class="form-check-label" for="head">
                                    Head
                                </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="flexRadioDefault" id="torso" onclick="bodypart='Torso';">
                                <label class="form-check-label" for="torso">
                                    Torso
                                </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="flexRadioDefault" id="leftarm" onclick="bodypart='LeftArm';">
                                <label class="form-check-label" for="leftarm">
                                    Left Arm
                                </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="flexRadioDefault" id="rightarm" onclick="bodypart='RightArm';">
                                <label class="form-check-label" for="rightarm">
                                    Right Arm
                                </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="flexRadioDefault" id="leftleg" onclick="bodypart='LeftLeg';">
                                <label class="form-check-label" for="leftleg">
                                    Left Leg
                                </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="flexRadioDefault" id="rightleg" onclick="bodypart='RightLeg';">
                                <label class="form-check-label" for="rightleg">
                                    Right Leg
                                </label>
                        </div>
                       
                    </div>
                    <hr>
                    <div class="modal-body">
                        <button type="button" style="background-color: #5A4C42;" class="btn btn-secondary btn-square-sm" id="364" onclick="num = 364;"></button>
                        <button type="button" style="background-color: #7C5C46;" class="btn btn-secondary btn-square-sm" id="217" onclick="num = 217;"></button>
                        <button type="button" style="background-color: #AF9483;" class="btn btn-secondary btn-square-sm" id="359" onclick="num = 359;"></button>
                        <button type="button" style="background-color: #CC8E69;" class="btn btn-secondary btn-square-sm" id="18" onclick="num = 18;"></button>
                        <button type="button" style="background-color: #EAB892;" class="btn btn-secondary btn-square-sm" id="125" onclick="num = 125;"></button>
                        <button type="button" style="background-color: #564236;" class="btn btn-secondary btn-square-sm" id="361" onclick="num = 361;"></button>
                        <button type="button" style="background-color: #694028;" class="btn btn-secondary btn-square-sm" id="192" onclick="num = 192;"></button>
                        <button type="button" style="background-color: #BC9B5D;" class="btn btn-secondary btn-square-sm" id="351" onclick="num = 351;"></button>
                        <button type="button" style="background-color: #C7AC78;" class="btn btn-secondary btn-square-sm" id="352" onclick="num = 352;"></button>
                        <button type="button" style="background-color: #D7C59A;" class="btn btn-secondary btn-square-sm" id="5" onclick="num = 5;"></button>
                        <button type="button" style="background-color: #957977;" class="btn btn-secondary btn-square-sm" id="153" onclick="num = 153;"></button>
                        <button type="button" style="background-color: #A34B4B;" class="btn btn-secondary btn-square-sm" id="1007" onclick="num = 1007;"></button>
                        <button type="button" style="background-color: #DA867A;" class="btn btn-secondary btn-square-sm" id="101" onclick="num = 101;"></button>
                        <button type="button" style="background-color: #FFC9C9;" class="btn btn-secondary btn-square-sm" id="1025" onclick="num = 1025;"></button>
                        <button type="button" style="background-color: #FF98DC;" class="btn btn-secondary btn-square-sm" id="330" onclick="num = 330;"></button>
                        <button type="button" style="background-color: #74869D;" class="btn btn-secondary btn-square-sm" id="135" onclick="num = 135;"></button>
                        <button type="button" style="background-color: #527CAE;" class="btn btn-secondary btn-square-sm" id="305" onclick="num = 305;"></button>
                        <button type="button" style="background-color: #80BBDC;" class="btn btn-secondary btn-square-sm" id="11" onclick="num = 11;"></button>
                        <button type="button" style="background-color: #B1A7FF;" class="btn btn-secondary btn-square-sm" id="1026" onclick="num = 1026;"></button>
                        <button type="button" style="background-color: #A75E9B;" class="btn btn-secondary btn-square-sm" id="321" onclick="num = 321;"></button>
                        <button type="button" style="background-color: #008F9C;" class="btn btn-secondary btn-square-sm" id="107" onclick="num = 107;"></button>
                        <button type="button" style="background-color: #5B9A4C;" class="btn btn-secondary btn-square-sm" id="310" onclick="num = 310;"></button>
                        <button type="button" style="background-color: #7C9C6B;" class="btn btn-secondary btn-square-sm" id="317" onclick="num = 317;"></button>
                        <button type="button" style="background-color: #A1C48C;" class="btn btn-secondary btn-square-sm" id="29" onclick="num = 29;"></button>
                        <button type="button" style="background-color: #E29B40;" class="btn btn-secondary btn-square-sm" id="105" onclick="num = 105;"></button>
                        <button type="button" style="background-color: #F5CD30;" class="btn btn-secondary btn-square-sm" id="24" onclick="num = 24;"></button>
                        <button type="button" style="background-color: #F8D96D;" class="btn btn-secondary btn-square-sm" id="334" onclick="num = 334;"></button>
                        <button type="button" style="background-color: #635F62;" class="btn btn-secondary btn-square-sm" id="199" onclick="num = 199;"></button>
                        <button type="button" style="background-color: #CDCDCD;" class="btn btn-secondary btn-square-sm" id="1002" onclick="num = 1002;"></button>
                        <button type="button" style="background-color: #F8F8F8;" class="btn btn-secondary btn-square-sm" id="1001" onclick="num = 1001;"></button>
                        <button type="button" style="background-color: #1B2A35;" class="btn btn-secondary btn-square-sm" id="26" onclick="num = 26;"></button>
                        <button type="button" style="background-color: #FF66CC;" class="btn btn-secondary btn-square-sm" id="1016" onclick="num = 1016;"></button>
                        <button type="button" style="background-color: #FF0000;" class="btn btn-secondary btn-square-sm" id="1004" onclick="num = 1004;"></button>
                        <button type="button" style="background-color: #C4281C;" class="btn btn-secondary btn-square-sm" id="21" onclick="num = 21;"></button>
                        <button type="button" style="background-color: #AA00AA;" class="btn btn-secondary btn-square-sm" id="1015" onclick="num = 1015;"></button>
                        <button type="button" style="background-color: #80BBDC;" class="btn btn-secondary btn-square-sm" id="11" onclick="num = 11;"></button>
                        <button type="button" style="background-color: #0000FF;" class="btn btn-secondary btn-square-sm" id="1010" onclick="num = 1010;"></button>
                        <button type="button" style="background-color: #2154B9;" class="btn btn-secondary btn-square-sm" id="1012" onclick="num = 1012;"></button>
                        <button type="button" style="background-color: #FDEA8D;" class="btn btn-secondary btn-square-sm" id="226" onclick="num = 226;"></button>
                        <button type="button" style="background-color: #4B974B;" class="btn btn-secondary btn-square-sm" id="37" onclick="num = 37;"></button>
                    </div>
                <div class="modal-footer">

                <script>
                function redirect() {   
                    if(bodypart != "" && num != 0)
                        window.location.replace("<?php echo env('APP_URL')."/bodycolors"; ?>?bpart="+bodypart+"&color="+num);   
                }  
                </script>

                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="redirect()">Save changes</button>
                </div>
            </div>  
        </div>
    </div>

<style>
/* RONIX 2018-style avatar editor */
.avatar-editor-heading{max-width:1120px;margin:24px auto 14px;padding:0 12px;display:flex;align-items:center;justify-content:space-between;gap:16px}
.avatar-editor-heading h1{font-size:30px;font-weight:400;color:#222;margin:0}
.avatar-editor-heading p{margin:0;color:#555;font-size:13px}
.avatar-editor-heading a{display:inline-block;background:#08b35b;color:#fff;text-decoration:none;padding:7px 12px;border-radius:3px}
.py-12:has(> .card){max-width:1120px;margin:0 auto!important;padding:0 12px 35px!important;display:grid!important;grid-template-columns:278px minmax(0,1fr);gap:14px;align-items:start}
.py-12:has(> .card)>.card:first-child{width:100%!important;min-width:0!important;border:1px solid #ccc;border-radius:0;box-shadow:0 1px 3px #0002;overflow:hidden;background:#fff}
.py-12:has(> .card)>.card:first-child>.card-header{display:none}
.py-12:has(> .card)>.card:first-child iframe{height:352px!important;background:#c5a078!important}
.py-12:has(> .card)>.card:first-child .card-body{padding:8px;gap:6px;flex-wrap:wrap}
.py-12:has(> .card)>.card:first-child .card-body .btn{font-size:13px;padding:6px 9px;border-radius:2px}
.py-12:has(> .card)>.card:first-child .card-body .btn-info,.py-12:has(> .card)>.card:first-child .card-body .btn-primary{background:#0875ad;border-color:#0875ad}
.py-12:has(> .card)>.card:nth-child(2){width:100%!important;min-width:0;border:0;background:transparent;box-shadow:none}
.py-12:has(> .card)>.card:nth-child(2)>.col{display:block!important;padding:0!important}
.avatar-tabs{height:42px;display:flex;align-items:stretch;overflow:visible;background:#fff;border:1px solid #ccc;margin:0 0 10px;position:relative;z-index:5}
.avatar-tab{display:flex;align-items:center;justify-content:center;gap:8px;min-width:0;padding:0 22px;color:#222;text-decoration:none;border:0;border-bottom:4px solid transparent;white-space:nowrap;font-size:15px}
.avatar-tab:hover{color:#0875ad;text-decoration:none;background:#f8f8f8}
.avatar-tab.active{border-bottom-color:#0875ad;font-weight:600;color:#222}
.avatar-tab-menu{position:relative;display:flex}
.avatar-chevron{font-size:13px;color:#555}
.avatar-menu{display:none;position:absolute;top:100%;left:0;min-width:145px;background:#fff;border:1px solid #ccc;box-shadow:0 3px 8px #0002;z-index:20}
.avatar-tab-menu:hover .avatar-menu,.avatar-tab-menu:focus-within .avatar-menu{display:block}
.avatar-menu a{display:block;padding:9px 13px;color:#333;text-decoration:none;font-size:13px}
.avatar-menu a:hover{background:#eef5fb;color:#0875ad}
.py-12:has(> .card)>.card:nth-child(2)>.col>.container{background:transparent;padding:0}
.py-12:has(> .card)>.card:nth-child(2) form[role=search]{margin:0 0 10px;background:#fff;border:1px solid #ccc;padding:8px}
.py-12:has(> .card)>.card:nth-child(2) form[role=search] .btn{background:#0875ad;border-color:#0875ad}
.py-12:has(> .card)>.card:nth-child(2) .btn-success{background:#00a650!important;border-color:#00a650!important;color:#fff!important;border-radius:3px}
.py-12:has(> .card)>.card:nth-child(2) .container-fluid{display:inline-flex!important;vertical-align:top;width:137px!important;padding:0 5px 10px}
.py-12:has(> .card)>.card:nth-child(2) .container-fluid>.row{width:100%;margin:0}
.py-12:has(> .card)>.card:nth-child(2) .container-fluid .card{width:100%!important;height:156px!important;border:1px solid #ccc;border-radius:2px;box-shadow:0 1px 3px #0002}
.py-12:has(> .card)>.card:nth-child(2) .container-fluid .card-img-top{height:112px;object-fit:contain;padding:5px}
.py-12:has(> .card)>.card:nth-child(2) .container-fluid .card-body{padding:6px}
.py-12:has(> .card)>.card:nth-child(2) .container-fluid .card-title{font-size:13px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;margin:0}
.avatar-scaling{background:#fff;border:1px solid #ccc;border-top:0;padding:14px 14px 12px}
.avatar-wearing-corner{position:absolute;top:0;right:0;width:0;height:0;border-top:38px solid #00a650;border-left:38px solid transparent;z-index:4;pointer-events:none}
.avatar-item-wearing{outline:3px solid #00a650;outline-offset:-3px;}
.avatar-item-toggle-form{position:absolute;top:0;left:0;width:100%;height:112px;margin:0;z-index:6}
.avatar-item-toggle-hitbox{display:block;width:100%;height:100%;padding:0;border:0;background:transparent;opacity:0;cursor:pointer}
.avatar-item-toggle-hitbox:focus-visible{opacity:.12;outline:3px solid #0875ad;background:#fff}

.avatar-scaling h3{font-size:33px;line-height:1.15;font-weight:400;color:#222;margin:2px 0 14px}
.avatar-scale-row{margin:17px 0 19px}
.avatar-scale-row label{display:flex;justify-content:space-between;align-items:center;color:#aaa;font-size:14px;margin-bottom:5px}
.avatar-scale-row label span:last-child{color:#222;font-size:13px}
.avatar-scale-row input{display:block;width:100%;height:16px;margin:0;appearance:none;-webkit-appearance:none;background:transparent;cursor:pointer}
.avatar-scale-row input::-webkit-slider-runnable-track{height:6px;border-radius:8px;background:#0875ad;box-shadow:0 1px 3px #0002}
.avatar-scale-row input::-moz-range-track{height:6px;border-radius:8px;background:#0875ad;box-shadow:0 1px 3px #0002}
.avatar-scale-row input::-webkit-slider-thumb{-webkit-appearance:none;appearance:none;width:24px;height:24px;margin-top:-9px;border-radius:50%;background:#0875ad;border:2px solid #06699d;box-shadow:0 1px 2px #0002}
.avatar-scale-row input::-moz-range-thumb{width:21px;height:21px;border-radius:50%;background:#0875ad;border:2px solid #06699d;box-shadow:0 1px 2px #0002}
.avatar-recovery{grid-column:1;display:grid;gap:12px;margin:0 0 24px;color:#333;font-size:14px}
.avatar-recovery-row{display:flex;align-items:center;justify-content:space-between;gap:8px;white-space:nowrap}
.avatar-recovery a{display:inline-block;background:#fff;border:1px solid #bbb;border-radius:3px;color:#333;text-decoration:none;padding:3px 8px;font-size:13px}
.avatar-recovery a:hover{background:#f3f3f3;text-decoration:none}
.avatar-refresh-button{display:inline-block;background:#fff;border:1px solid #bbb;border-radius:3px;color:#333;padding:3px 8px;font-size:13px;cursor:pointer}
.avatar-refresh-button:hover{background:#f3f3f3}

@media(max-width:700px){.py-12:has(> .card){grid-template-columns:minmax(0,1fr)}.py-12:has(> .card)>.card:first-child{max-width:340px;margin:auto}.avatar-editor-heading{align-items:flex-start;flex-direction:column}.avatar-tabs{overflow-x:auto}.avatar-tab{padding:0 13px}.avatar-recovery{max-width:340px;width:100%;margin:0 auto 24px}}
</style>

<script>
document.addEventListener('DOMContentLoaded',function(){
  const layout=document.querySelector('.py-12:has(> .card)');
  const card=layout&&layout.querySelector(':scope > .card:first-child');
  const preview=card&&card.querySelector('iframe');
  if(!preview||!card||!layout)return;

  const definitions=[
    {key:'height',label:'Height',value:100,min:50,max:150},
    {key:'width',label:'Width',value:100,min:50,max:150},
    {key:'head',label:'Head',value:100,min:50,max:150},
    {key:'proportion',label:'Proportion',value:0,min:0,max:100},
    {key:'bodyType',label:'Body Type',value:0,min:0,max:100}
  ];
  const panel=document.createElement('section');
  panel.className='avatar-scaling';
  panel.innerHTML='<h3>Scaling</h3>'+definitions.map((item,i)=>
    '<div class="avatar-scale-row"><label for="avatar-scale-'+i+'"><span>'+item.label+'</span><span data-value="'+item.key+'">'+item.value+'%</span></label><input id="avatar-scale-'+i+'" type="range" min="'+item.min+'" max="'+item.max+'" value="'+item.value+'" data-scale="'+item.key+'"></div>'
  ).join('');
  card.appendChild(panel);

  const recovery=document.createElement('div');
  recovery.className='avatar-recovery';
  recovery.innerHTML='<div class="avatar-recovery-row"><span>Avatar isn\'t loading correctly?</span><button class="avatar-refresh-button" type="button">Refresh</button></div>';
  recovery.querySelector('button').addEventListener('click',function(){
    window.location.reload();
  });
  layout.appendChild(recovery);

  function syncPreview(){
    const values={};
    panel.querySelectorAll('input[data-scale]').forEach(input=>{
      const value=Number(input.value);
      values[input.dataset.scale]=value;
      const label=panel.querySelector('[data-value="'+input.dataset.scale+'"]');
      if(label)label.textContent=value+'%';
    });
    try{preview.contentWindow.postMessage({type:'ronix-avatar-scale',values},window.location.origin);}catch(e){}
  }
  panel.querySelectorAll('input[data-scale]').forEach(input=>input.addEventListener('input',syncPreview));
  preview.addEventListener('load',syncPreview);
  syncPreview();
});
</script>

</x-app-layout>
