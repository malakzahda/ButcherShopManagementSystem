<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Butcher Shop Management')</title>
    <style>
        :root{--navy:#18283a;--red:#bd2f32;--cream:#f6f1ea;--white:#fff;--green:#1f8a70;--line:#e7ddd2}
        *{box-sizing:border-box} body{margin:0;font-family:Tahoma,Arial,sans-serif;background:var(--cream);color:#243342}
        .shell{display:grid;grid-template-columns:240px 1fr;min-height:100vh}
        .sidebar{background:var(--navy);color:#fff;padding:24px 18px}.brand{font-size:22px;font-weight:bold;margin-bottom:32px}.brand span{color:#f27c7f}
        .nav a{display:block;color:#dce5ed;text-decoration:none;padding:12px 14px;border-radius:10px;margin:6px 0}.nav a:hover,.nav a.active{background:#263950;color:#fff}
        .content{padding:28px}.top{display:flex;justify-content:space-between;align-items:center;margin-bottom:22px}.top h1{margin:0}
        .btn{border:0;border-radius:9px;padding:10px 16px;text-decoration:none;display:inline-block;cursor:pointer;font-weight:bold}.btn-primary{background:var(--red);color:#fff}.btn-dark{background:var(--navy);color:#fff}.btn-light{background:#fff;border:1px solid var(--line);color:#243342}
        .cards{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px}.card{background:#fff;border:1px solid var(--line);border-radius:14px;padding:18px;box-shadow:0 5px 18px rgba(24,40,58,.05)}
        .metric{font-size:28px;font-weight:bold;margin-top:8px}.grid{display:grid;grid-template-columns:1.4fr 1fr;gap:16px;margin-top:16px}
        table{width:100%;border-collapse:collapse}th,td{text-align:right;padding:12px;border-bottom:1px solid #eee}th{color:#718091;font-size:13px}
        .alert{padding:12px;border-radius:9px;margin-bottom:14px}.alert-success{background:#def4eb;color:#176653}.alert-error{background:#fde5e5;color:#9c2427}.low{color:#a9292d;font-weight:bold}.badge{padding:5px 9px;border-radius:20px;background:#edf1f4;font-size:12px}
        .form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}.field label{display:block;margin-bottom:6px;font-weight:bold}.field input,.field select{width:100%;padding:11px;border:1px solid #d9d2c8;border-radius:8px;background:#fff}
        .actions{display:flex;gap:8px}.danger{background:#fff0f0;color:#a9292d;border:1px solid #ffd1d1}.logout{background:none;border:0;color:#dce5ed;width:100%;text-align:right;padding:12px 14px;cursor:pointer;font-family:inherit}
        .bar-row{display:grid;grid-template-columns:100px 1fr 70px;align-items:center;gap:8px;margin:10px 0}.bar{height:10px;background:#eee;border-radius:10px;overflow:hidden}.bar i{display:block;height:100%;background:var(--red)}
        @media(max-width:900px){.shell{grid-template-columns:1fr}.sidebar{position:relative}.nav{display:flex;gap:4px;overflow:auto}.nav a{white-space:nowrap}.cards{grid-template-columns:1fr}.grid{grid-template-columns:1fr}.form-grid{grid-template-columns:1fr}}
        @media print{.sidebar,.no-print{display:none}.shell{display:block}.content{padding:0}}
    </style>
</head>
<body>
<div class="shell">
    <aside class="sidebar">
        <div class="brand">Al Haramin <span>Butcher Shop</span></div>
        <nav class="nav">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard')?'active':'' }}">Dashboard</a>
            <a href="{{ route('catalog.index') }}" class="{{ request()->routeIs('catalog.*')?'active':'' }}">Product Catalog (API)</a>
            <a href="{{ route('pos') }}" class="{{ request()->routeIs('pos')?'active':'' }}">Point of Sale</a>
            @if(auth()->user()?->role === 'manager')
                <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*')?'active':'' }}">Manage Products</a>
            @endif
        </nav>
        <form method="POST" action="{{ route('logout') }}" style="margin-top:28px">@csrf <button class="logout">Log Out</button></form>
    </aside>
    <main class="content">
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif
        @yield('content')
    </main>
</div>
</body>
</html>
