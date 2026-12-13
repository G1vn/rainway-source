<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Storage;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

function rainwayInput($data)
{
    if (!is_scalar($data)) {
        return '';
    }

    return trim((string) $data);
}

Route::any('/', function () {
    return view('welcome');
});

Route::any('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::any('/shop', function () {
    return view('shop');
})->middleware(['auth', 'verified'])->name('shop');

Route::any('/settings', function () {
    return view('settings');
})->middleware(['auth', 'verified'])->name('settings');

Route::any('/avatar', function () {
    return view('avatar');
})->middleware(['auth', 'verified'])->name('avatar');

Route::any('/profile', function () {
    return view('profile');
})->middleware(['auth', 'verified'])->name('profile');

Route::any('/games', function () {
    return view('games');
})->middleware(['auth', 'verified'])->name('games');

Route::any('/users', function () {
    return view('users');
})->middleware(['auth', 'verified'])->name('users');

Route::any('/download', function () {
    return view('download');
})->middleware(['auth', 'verified'])->name('download');

Route::any('/item', function () {
    return view('item');
})->middleware(['auth', 'verified'])->name('item');

Route::get('/downloadfile', function () {
    return Storage::download('Rainway Setup.exe');
})->middleware(['auth', 'verified'])->name('downloadfile');

Route::get('/join', function () {
    return view('join');
})->middleware(['auth', 'verified'])->name('join');

Route::any('/search', function () {
    session(['searched' => 'true']);

    $q = rainwayInput(Request::get('q', ''));

    if ($q != '') {
        $users = DB::table('users')
            ->where('name', 'LIKE', '%' . $q . '%')
            ->where('status', 1)
            ->whereNotNull('email_verified_at')
            ->paginate(10);

        if ($users->isEmpty()) {
            session(['data' => '']);
        } else {
            session(['data' => $users]);
        }

        $users->setPath('/search?q=' . urlencode($q));
    }

    return view('users');
})->middleware(['auth', 'verified'])->name('search');

Route::any('/itemsearch', function () {
    session(['itemsearched' => 'true']);

    $q = rainwayInput(Request::get('q', ''));
    $filter = rainwayInput(Request::get('filter', ''));

    if ($q != '') {
        if ($filter != '') {
            if ($filter == 'clothing') {
                $items = DB::table('shop')
                    ->where(function ($query) {
                        $query->where('type', 'shirt')
                            ->orWhere('type', 't-shirt')
                            ->orWhere('type', 'pants');
                    })
                    ->where('name', 'LIKE', '%' . $q . '%')
                    ->paginate(12);
            } else {
                $items = DB::table('shop')
                    ->where('type', $filter)
                    ->where('name', 'LIKE', '%' . $q . '%')
                    ->paginate(12);
            }

            $items->setPath('/itemsearch?q=' . urlencode($q) . '&filter=' . urlencode($filter));
        } else {
            $items = DB::table('shop')
                ->where('name', 'LIKE', '%' . $q . '%')
                ->paginate(12);

            $items->setPath('/itemsearch?q=' . urlencode($q));
        }

        if ($items->isEmpty()) {
            session(['itemdata' => '']);
        } else {
            session(['itemdata' => $items]);
        }
    }

    return view('shop');
})->middleware(['auth', 'verified'])->name('itemsearch');

Route::any('/avatarsearch', function () {
    session(['avatarsearched' => 'true']);

    $q = rainwayInput(Request::get('q', ''));
    $filter = rainwayInput(Request::get('filter', ''));

    $userid = Auth::user()->id;

    if ($q != '') {
        if ($filter != '') {
            if ($filter == 'clothing') {
                $items = DB::table('owneditems')
                    ->where('user', $userid)
                    ->where(function ($query) {
                        $query->where('type', 'shirt')
                            ->orWhere('type', 't-shirt')
                            ->orWhere('type', 'pants');
                    })
                    ->where('itemname', 'LIKE', '%' . $q . '%')
                    ->paginate(3);
            } else {
                $items = DB::table('owneditems')
                    ->where('user', $userid)
                    ->where('type', $filter)
                    ->where('itemname', 'LIKE', '%' . $q . '%')
                    ->paginate(3);
            }

            $items->setPath('/avatarsearch?q=' . urlencode($q) . '&filter=' . urlencode($filter));
        } else {
            $items = DB::table('owneditems')
                ->where('user', $userid)
                ->where('itemname', 'LIKE', '%' . $q . '%')
                ->paginate(3);

            $items->setPath('/avatarsearch?q=' . urlencode($q));
        }

        if ($items->isEmpty()) {
            session(['avatardata' => '']);
        } else {
            session(['avatardata' => $items]);
        }
    }

    return view('avatar');
})->middleware(['auth', 'verified'])->name('avatarsearch');

Route::any('/adminsearch', function () {
    abort_unless((int) Auth::user()->admin === 1, 403);

    session(['adminsearched' => 'true']);

    $q = rainwayInput(Request::get('q', ''));

    if ($q != '') {
        $users = DB::table('users')
            ->where('name', 'LIKE', '%' . $q . '%')
            ->paginate(10);

        if ($users->isEmpty()) {
            session(['admindata' => '']);
        } else {
            session(['admindata' => $users]);
        }

        $users->setPath('/adminsearch?q=' . urlencode($q));
    }

    return view('adminpanel');
})->middleware(['auth', 'verified'])->name('adminsearch');

Route::post('/banuser', function () {
    abort_unless((int) Auth::user()->admin === 1, 403);

    $username = rainwayInput($_POST['username_ban'] ?? '');

    $id = DB::table('users')->where('name', $username)->value('id');
    $page = max(1, (int) ceil(($id ?? 1) / 10));

    if ($id != 1 && $id != 2 && $id !== null) {
        DB::table('users')
            ->where('name', $username)
            ->update([
                'status' => 0,
                'admin' => 0
            ]);
    }

    return redirect('/adminpanel?page=' . $page);
})->middleware(['auth', 'verified'])->name('banuser');

Route::post('/unbanuser', function () {
    abort_unless((int) Auth::user()->admin === 1, 403);

    $username = rainwayInput($_POST['username_unban'] ?? '');

    $id = DB::table('users')->where('name', $username)->value('id');
    $page = max(1, (int) ceil(($id ?? 1) / 10));

    if ($id !== null) {
        DB::table('users')
            ->where('name', $username)
            ->update(['status' => 1]);
    }

    return redirect('/adminpanel?page=' . $page);
})->middleware(['auth', 'verified'])->name('unbanuser');

Route::post('/adminpromote', function () {
    abort_unless((int) Auth::user()->admin === 1, 403);

    $username = rainwayInput($_POST['username_promote'] ?? '');

    $id = DB::table('users')->where('name', $username)->value('id');
    $page = max(1, (int) ceil(($id ?? 1) / 10));

    if ($id !== null) {
        DB::table('users')
            ->where('name', $username)
            ->update(['admin' => 1]);
    }

    return redirect('/adminpanel?page=' . $page);
})->middleware(['auth', 'verified'])->name('adminpromote');

Route::post('/admindemote', function () {
    abort_unless((int) Auth::user()->admin === 1, 403);

    $username = rainwayInput($_POST['username_demote'] ?? '');

    $id = DB::table('users')->where('name', $username)->value('id');
    $page = max(1, (int) ceil(($id ?? 1) / 10));

    if ($id != 1 && $id != 2 && $id !== null) {
        DB::table('users')
            ->where('name', $username)
            ->update(['admin' => 0]);
    }

    return redirect('/adminpanel?page=' . $page);
})->middleware(['auth', 'verified'])->name('admindemote');

Route::get('/renderavatar', function () {
    $userid = Auth::user()->id;

    $renderurl = 'http://renderservice.rainway.xyz/render.php?';

    $items = DB::table('owneditems')
        ->where('user', $userid)
        ->where('wearing', 1)
        ->paginate(9999999);

    $assetnumber = 1;

    foreach ($items as $data) {
        $renderurl .= 'asset' . $assetnumber . '=' . $data->robloxid . '&';
        $assetnumber++;
    }

    $render = file_get_contents($renderurl);

    if ($render === false) {
        abort(502, 'Avatar rendering service unavailable.');
    }

    DB::table('users')
        ->where('id', $userid)
        ->update(['avatar' => $render]);

    return redirect('/avatar');
})->middleware(['auth', 'verified'])->name('renderavatar');

Route::get('/bodycolors', function () {
    $bodypart = rainwayInput($_GET['bpart'] ?? '');
    $color = rainwayInput($_GET['color'] ?? '');

    $userid = Auth::user()->id;

    $allowedParts = [
        'Head',
        'Torso',
        'LeftArm',
        'RightArm',
        'LeftLeg',
        'RightLeg'
    ];

    if ($bodypart !== 'all' && !in_array($bodypart, $allowedParts, true)) {
        abort(400, 'Invalid body part.');
    }

    if ($bodypart !== 'all') {
        DB::table('users')
            ->where('id', $userid)
            ->update([$bodypart => $color]);
    } else {
        DB::table('users')
            ->where('id', $userid)
            ->update([
                'Head' => $color,
                'Torso' => $color,
                'LeftArm' => $color,
                'RightArm' => $color,
                'LeftLeg' => $color,
                'RightLeg' => $color
            ]);
    }

    $head = DB::table('users')->where('id', $userid)->value('Head');
    $torso = DB::table('users')->where('id', $userid)->value('Torso');
    $leftarm = DB::table('users')->where('id', $userid)->value('LeftArm');
    $rightarm = DB::table('users')->where('id', $userid)->value('RightArm');
    $leftleg = DB::table('users')->where('id', $userid)->value('LeftLeg');
    $rightleg = DB::table('users')->where('id', $userid)->value('RightLeg');

    $url = 'https://renderservice.rainway.xyz/bodycolors.php?' . http_build_query([
        'head' => $head,
        'torso' => $torso,
        'rightarm' => $rightarm,
        'leftarm' => $leftarm,
        'rightleg' => $rightleg,
        'leftleg' => $leftleg
    ]);

    return redirect()->away($url);
})->middleware(['auth', 'verified'])->name('bodycolors');

Route::any('/redraw', function () {
    $userid = Auth::user()->id;

    $head = DB::table('users')->where('id', $userid)->value('Head');
    $torso = DB::table('users')->where('id', $userid)->value('Torso');
    $leftarm = DB::table('users')->where('id', $userid)->value('LeftArm');
    $rightarm = DB::table('users')->where('id', $userid)->value('RightArm');
    $leftleg = DB::table('users')->where('id', $userid)->value('LeftLeg');
    $rightleg = DB::table('users')->where('id', $userid)->value('RightLeg');

    $url = 'https://renderservice.rainway.xyz/bodycolors.php?' . http_build_query([
        'head' => $head,
        'torso' => $torso,
        'rightarm' => $rightarm,
        'leftarm' => $leftarm,
        'rightleg' => $rightleg,
        'leftleg' => $leftleg
    ]);

    return redirect()->away($url);
})->middleware(['auth', 'verified'])->name('redraw');

Route::post('/changeblurb', function () {
    $blurb = rainwayInput($_POST['blurb'] ?? '');
    $userid = Auth::user()->id;

    $url = '/profile?id=' . $userid;

    if (strlen($blurb) <= 765) {
        DB::table('users')
            ->where('id', $userid)
            ->update(['blurb' => $blurb]);
    } else {
        $url = '/settings?error=true';
    }

    return redirect($url);
})->middleware(['auth', 'verified'])->name('changeblurb');

Route::post('/createitem', function () {
    abort_unless((int) Auth::user()->admin === 1, 403);

    $name = rainwayInput($_POST['name'] ?? '');
    $description = rainwayInput($_POST['desc'] ?? '');
    $price = abs((float) ($_POST['price'] ?? 0));
    $assetid = abs((int) rainwayInput($_POST['id'] ?? '0'));
    $type = rainwayInput($_POST['type'] ?? '');

    $thumbnail = @file_get_contents(
        'https://renderservice.rainway.xyz/thumbnail.php?id=' . $assetid
    );

    $creator = Auth::user()->id;

    $query = DB::table('shop')->where('robloxid', $assetid)->value('name');
    $q = DB::table('shop')->where('name', $name)->value('name');

    $supportedtypes = ['hat', 'face', 'shirt', 't-shirt', 'pants'];
    $found = in_array($type, $supportedtypes, true);

    if (
        empty($query) &&
        empty($q) &&
        $assetid > 0 &&
        $found &&
        !empty($name) &&
        !empty($description) &&
        !empty($thumbnail)
    ) {
        if ($type != 'hat') {
            $target_dir = $_SERVER['DOCUMENT_ROOT'] . '/../rainway.cf/API/Assets/' . $type;

            if (
                isset($_FILES['item_png']) &&
                $_FILES['item_png']['error'] === UPLOAD_ERR_OK
            ) {
                $tmp = $_FILES['item_png']['tmp_name'];
                $check = getimagesize($tmp);

                if ($check !== false) {
                    move_uploaded_file($tmp, $target_dir . '/' . $assetid . '.png');
                }
            }
        } else {
            $textureDir = $_SERVER['DOCUMENT_ROOT'] . '/../rainway.cf/API/Assets/hat/textures';
            $meshDir = $_SERVER['DOCUMENT_ROOT'] . '/../rainway.cf/API/Assets/hat/meshlinks';
            $hatDir = $_SERVER['DOCUMENT_ROOT'] . '/../rainway.cf/API/Assets/hat';

            if (isset($_FILES['texture']) && $_FILES['texture']['error'] === UPLOAD_ERR_OK) {
                $tmp = $_FILES['texture']['tmp_name'];

                if (getimagesize($tmp) !== false) {
                    move_uploaded_file($tmp, $textureDir . '/' . $assetid . '.png');
                }
            }

            if (
                isset($_FILES['mesh']) &&
                $_FILES['mesh']['error'] === UPLOAD_ERR_OK &&
                strtolower(pathinfo($_FILES['mesh']['name'], PATHINFO_EXTENSION)) === 'mesh'
            ) {
                move_uploaded_file(
                    $_FILES['mesh']['tmp_name'],
                    $meshDir . '/' . $assetid . '.mesh'
                );
            }

            if (
                isset($_FILES['rbxm']) &&
                $_FILES['rbxm']['error'] === UPLOAD_ERR_OK &&
                in_array(
                    strtolower(pathinfo($_FILES['rbxm']['name'], PATHINFO_EXTENSION)),
                    ['rbxm', 'rbxmx'],
                    true
                )
            ) {
                move_uploaded_file(
                    $_FILES['rbxm']['tmp_name'],
                    $hatDir . '/' . $assetid . '.rbxm'
                );
            }
        }

        DB::table('shop')->insert([
            'name' => $name,
            'description' => $description,
            'price' => $price,
            'thumbnail' => $thumbnail,
            'robloxid' => $assetid,
            'onsale' => 1,
            'creator' => $creator,
            'type' => $type
        ]);
    }

    return redirect('/shop');
})->middleware(['auth', 'verified'])->name('createitem');

Route::post('/edititem', function () {
    abort_unless((int) Auth::user()->admin === 1, 403);

    $itemid = abs((int) rainwayInput($_POST['itemid'] ?? '0'));
    $name = rainwayInput($_POST['name'] ?? '');
    $description = rainwayInput($_POST['desc'] ?? '');
    $price = abs((float) ($_POST['price'] ?? 0));
    $assetid = abs((int) rainwayInput($_POST['id'] ?? '0'));
    $type = rainwayInput($_POST['type'] ?? '');

    $thumbnail = @file_get_contents(
        'https://renderservice.rainway.xyz/thumbnail.php?id=' . $assetid
    );

    $supportedtypes = ['hat', 'face', 'shirt', 't-shirt', 'pants'];
    $found = in_array($type, $supportedtypes, true);

    if (
        $assetid > 0 &&
        $itemid > 0 &&
        $found &&
        !empty($name) &&
        !empty($description) &&
        !empty($thumbnail)
    ) {
        if ($type != 'hat') {
            $target_dir = $_SERVER['DOCUMENT_ROOT'] . '/../rainway.cf/API/Assets/' . $type;

            if (
                isset($_FILES['item_png']) &&
                $_FILES['item_png']['error'] === UPLOAD_ERR_OK
            ) {
                $tmp = $_FILES['item_png']['tmp_name'];

                if (getimagesize($tmp) !== false) {
                    move_uploaded_file($tmp, $target_dir . '/' . $assetid . '.png');
                }
            }
        } else {
            $textureDir = $_SERVER['DOCUMENT_ROOT'] . '/../rainway.cf/API/Assets/hat/textures';
            $meshDir = $_SERVER['DOCUMENT_ROOT'] . '/../rainway.cf/API/Assets/hat/meshlinks';
            $hatDir = $_SERVER['DOCUMENT_ROOT'] . '/../rainway.cf/API/Assets/hat';

            if (isset($_FILES['texture']) && $_FILES['texture']['error'] === UPLOAD_ERR_OK) {
                $tmp = $_FILES['texture']['tmp_name'];

                if (getimagesize($tmp) !== false) {
                    move_uploaded_file($tmp, $textureDir . '/' . $assetid . '.png');
                }
            }

            if (
                isset($_FILES['mesh']) &&
                $_FILES['mesh']['error'] === UPLOAD_ERR_OK &&
                strtolower(pathinfo($_FILES['mesh']['name'], PATHINFO_EXTENSION)) === 'mesh'
            ) {
                move_uploaded_file(
                    $_FILES['mesh']['tmp_name'],
                    $meshDir . '/' . $assetid . '.mesh'
                );
            }

            if (
                isset($_FILES['rbxm']) &&
                $_FILES['rbxm']['error'] === UPLOAD_ERR_OK &&
                in_array(
                    strtolower(pathinfo($_FILES['rbxm']['name'], PATHINFO_EXTENSION)),
                    ['rbxm', 'rbxmx'],
                    true
                )
            ) {
                move_uploaded_file(
                    $_FILES['rbxm']['tmp_name'],
                    $hatDir . '/' . $assetid . '.rbxm'
                );
            }
        }

        DB::table('shop')
            ->where('itemid', $itemid)
            ->update([
                'name' => $name,
                'description' => $description,
                'price' => $price,
                'thumbnail' => $thumbnail,
                'robloxid' => $assetid,
                'onsale' => 1,
                'type' => $type
            ]);

        DB::table('owneditems')
            ->where('itemid', $itemid)
            ->update([
                'itemname' => $name,
                'robloxid' => $assetid,
                'type' => $type
            ]);
    }

    return redirect('/item?id=' . $itemid);
})->middleware(['auth', 'verified'])->name('edititem');

Route::post('/buyitem', function () {
    $userid = Auth::user()->id;
    $id = abs((int) rainwayInput($_POST['itemid'] ?? '0'));

    $itemowned = DB::table('owneditems')
        ->where('user', $userid)
        ->where('itemid', $id)
        ->value('itemid');

    $rainbux = Auth::user()->rainbux;

    $type = DB::table('shop')->where('itemid', $id)->value('type');
    $assetid = DB::table('shop')->where('itemid', $id)->value('robloxid');
    $price = DB::table('shop')->where('itemid', $id)->value('price');
    $itemname = DB::table('shop')->where('itemid', $id)->value('name');

    if (
        empty($itemowned) &&
        $price !== null &&
        $rainbux >= $price &&
        !empty($itemname)
    ) {
        $rainbux = $rainbux - $price;

        DB::table('users')
            ->where('id', $userid)
            ->update(['rainbux' => $rainbux]);

        DB::table('owneditems')->insert([
            'user' => $userid,
            'itemid' => $id,
            'robloxid' => $assetid,
            'itemname' => $itemname,
            'type' => $type
        ]);
    }

    return redirect('/item?id=' . $id);
})->middleware(['auth', 'verified'])->name('buyitem');

Route::any('/adminpanel', function () {
    abort_unless((int) Auth::user()->admin === 1, 403);

    return view('adminpanel');
})->middleware(['auth', 'verified'])->name('adminpanel');

Route::post('/wearitem', function () {
    $itemid = abs((int) rainwayInput($_POST['id'] ?? '0'));
    $userid = Auth::user()->id;

    $items = DB::table('owneditems')
        ->where('user', $userid)
        ->paginate(999999);

    $assetnumber = 1;

    foreach ($items as $data) {
        if ($data->itemid == $itemid) {
            break;
        }

        $assetnumber++;
    }

    $page = max(1, (int) ceil($assetnumber / 3));
    $url = '/avatar?page=' . $page;

    $wearing = DB::table('owneditems')
        ->where('user', $userid)
        ->where('itemid', $itemid)
        ->value('wearing');

    $type = DB::table('owneditems')
        ->where('user', $userid)
        ->where('itemid', $itemid)
        ->value('type');

    $typecount = DB::table('owneditems')
        ->where('user', $userid)
        ->where('type', $type)
        ->where('wearing', 1)
        ->count();

    if ($wearing === 0 || $wearing === '0') {
        if ($type == 'hat' && $typecount < 5) {
            DB::table('owneditems')
                ->where('user', $userid)
                ->where('itemid', $itemid)
                ->update(['wearing' => 1]);
        } elseif ($typecount == 0) {
            DB::table('owneditems')
                ->where('user', $userid)
                ->where('itemid', $itemid)
                ->update(['wearing' => 1]);
        } else {
            $url .= '&error=true';
        }
    } elseif ($wearing !== null) {
        DB::table('owneditems')
            ->where('user', $userid)
            ->where('itemid', $itemid)
            ->update(['wearing' => 0]);
    }

    return redirect($url);
})->middleware(['auth', 'verified'])->name('wearitem');


Route::get('/builders-club', function () {
    return view('builders-club');
})->middleware(['auth', 'verified'])->name('builders-club');

Route::post('/builders-club/join', function (\Illuminate\Http\Request $request) {
    $validated = $request->validate(['tier' => 'required|in:free,classic,turbo,outrageous']);
    $alreadyInClub = false;
    $bonusAwarded = false;

    DB::transaction(function () use ($validated, &$alreadyInClub, &$bonusAwarded) {
        $user = DB::table('users')->where('id', Auth::id())->lockForUpdate()->first();
        if (!$user || !empty($user->ronix_builders_club)) {
            $alreadyInClub = true;
            return;
        }

        $changes = ['ronix_builders_club' => $validated['tier']];
        if ($validated['tier'] !== 'free' && !(bool) $user->ronix_bc_bonus_claimed) {
            $changes['ronix_robux'] = (int) $user->ronix_robux + 100;
            $changes['ronix_bc_bonus_claimed'] = true;
            $bonusAwarded = true;
        }
        DB::table('users')->where('id', Auth::id())->update($changes);
    });

    if ($alreadyInClub) {
        return redirect()->route('builders-club')->with('status', 'Your already In a club');
    }

    $message = 'You joined ' . ucfirst($validated['tier']) . ' Builders Club!';
    if ($bonusAwarded) $message .= ' Your one-time R$100 signing bonus has been added.';
    return redirect()->route('builders-club')->with('status', $message);
})->middleware(['auth', 'verified'])->name('builders-club.join');

require __DIR__ . '/auth.php';
