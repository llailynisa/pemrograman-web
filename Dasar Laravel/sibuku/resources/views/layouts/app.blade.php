<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SiBuku')</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; color: #243447; background: #eef2f5; }
        header, main { max-width: 1100px; margin: auto; padding: 20px; }
        nav { display: flex; gap: 18px; flex-wrap: wrap; }
        a { color: #075ca3; }
        
        .card { padding: 24px; background: white; margin: 16px 0; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        .card h2 { margin-top: 0; border-bottom: 1px solid #eef2f5; padding-bottom: 12px; }
        
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 15px; }
        label { display: block; margin-top: 14px; font-weight: 600; font-size: 0.9rem; color: #334e68; }
        input, select { 
            padding: 10px 12px; font: inherit; width: 100%; margin-top: 6px;
            border: 1px solid #cbd5e1; border-radius: 6px; transition: border-color 0.2s;
        }
        input:focus, select:focus { outline: none; border-color: #075ca3; box-shadow: 0 0 0 3px rgba(7, 92, 163, 0.1); }
        
        .error { background: #fee2e2; color: #991b1b; padding: 12px 16px; border-radius: 6px; border-left: 4px solid #dc2626; }
        .success { background: #dcfce7; color: #166534; padding: 12px 16px; border-radius: 6px; border-left: 4px solid #16a34a; }
        
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { text-align: left; padding: 12px 10px; border-bottom: 1px solid #e2e8f0; }
        th { background: #f8fafc; font-weight: 600; color: #475569; }
        tr:hover td { background: #f8fafc; }

        /* Styling Tombol Aksi & Form */
        .aksi-group { display: flex; gap: 8px; align-items: center; }
        .inline { display: inline; margin: 0; }
        
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 5px;
            padding: 6px 12px; font-size: 0.85rem; font-weight: 600;
            border-radius: 6px; text-decoration: none; cursor: pointer;
            border: 1px solid transparent; transition: all 0.15s ease;
        }
        .btn-edit {
            background-color: #fef3c7; color: #b45309; border-color: #fde68a;
        }
        .btn-edit:hover { background-color: #fde68a; color: #92400e; }

        .btn-delete {
            background-color: #fee2e2; color: #b91c1c; border-color: #fecaca;
        }
        .btn-delete:hover { background-color: #fecaca; color: #991b1b; }

        .btn-primary {
            background-color: #075ca3; color: #ffffff; padding: 10px 18px; font-size: 0.95rem;
        }
        .btn-primary:hover { background-color: #05467d; }

        .btn-secondary {
            background-color: #f1f5f9; color: #475569; border-color: #cbd5e1; padding: 10px 18px; font-size: 0.95rem;
        }
        .btn-secondary:hover { background-color: #e2e8f0; }

        .form-actions { display: flex; gap: 10px; margin-top: 20px; padding-top: 16px; border-top: 1px solid #eef2f5; }
        .pagination { display: flex; gap: 15px; align-items: center; margin-top: 20px; }
        .pagination a { padding: 6px 12px; background: #f1f5f9; border-radius: 6px; text-decoration: none; font-weight: 600; }
        .pagination a:hover { background: #e2e8f0; }
    </style>
    @stack('styles')
</head>
<body>
<header><h1>SiBuku</h1><nav>
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <a href="{{ route('buku.index') }}">Data Buku</a>
    @if (Route::has('buku.create'))
        <a href="{{ route('buku.create') }}">Tambah Buku</a>
    @endif
</nav></header>
<main>
    @if (session('success'))
        <p class="success" role="status">{{ session('success') }}</p>
    @endif
    @if ($errors->any())
        <div class="error" role="alert"><strong>Periksa kembali input:</strong><ul>
            @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul></div>
    @endif
    @yield('content')
</main>
</body>
</html>