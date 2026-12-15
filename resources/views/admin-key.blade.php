<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RONIX Admin Access</title>
</head>
<body style="margin:0;background:#111827;font-family:Arial,sans-serif;color:#f9fafb;min-height:100vh;display:grid;place-items:center;padding:20px">
    <main style="width:100%;max-width:420px;background:#1f2937;border:1px solid #374151;border-radius:12px;padding:28px;box-sizing:border-box">
        <h1 style="font-size:25px;margin:0 0 8px">RONIX Admin</h1>
        <p style="color:#cbd5e1;margin:0 0 22px">Enter the private admin key to unlock the control panel.</p>

        @if (!$keyConfigured)
            <div role="alert" style="background:#7f1d1d;color:#fee2e2;padding:12px;border-radius:7px">
                Admin access is not configured. The site owner must set RONIX_ADMIN_KEY in Render's Environment settings.
            </div>
        @else
            @if ($errors->any())
                <div role="alert" style="background:#7f1d1d;color:#fee2e2;padding:10px 12px;border-radius:7px;margin-bottom:12px">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('adminpanel.unlock') }}" method="POST">
                @csrf
                <label for="admin-key" style="display:block;font-size:13px;color:#e5e7eb;margin-bottom:7px">Admin key</label>
                <input id="admin-key" name="key" type="password" required autocomplete="off" autofocus
                    style="width:100%;box-sizing:border-box;padding:12px;border:1px solid #4b5563;border-radius:7px;background:#111827;color:white;font-size:15px;margin-bottom:14px">
                <button type="submit" style="width:100%;padding:12px;border:0;border-radius:7px;background:#dc2626;color:white;font-size:15px;font-weight:700;cursor:pointer">
                    Unlock Admin Panel
                </button>
            </form>
        @endif
    </main>
</body>
</html>
