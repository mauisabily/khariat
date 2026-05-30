<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#0D3B12">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <title>@yield('title', 'Admin') - e-Khairat</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #0D3B12;
            --primary-light: #1B5E20;
            --primary-accent: #4CAF50;
            --secondary: #D4AF37;
            --white: #FFFFFF;
            --gray-50: #F8F9FA;
            --gray-100: #F1F3F5;
            --gray-200: #E9ECEF;
            --gray-400: #ADB5BD;
            --gray-500: #6C757D;
            --gray-700: #495057;
            --gray-900: #212529;
            --success: #2E7D32;
            --warning: #F9A825;
            --danger: #C62828;
            --info: #0277BD;
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.08);
            --shadow-md: 0 4px 12px rgba(0,0,0,0.1);
            --radius: 12px;
            --radius-lg: 16px;
            --nav-height: 64px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif;
            color: var(--gray-900);
            background: var(--gray-50);
            min-height: 100vh;
            min-height: 100dvh;
            -webkit-font-smoothing: antialiased;
            padding-bottom: calc(var(--nav-height) + 24px);
        }

        .app-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 50%, var(--primary-accent) 100%);
            color: var(--white);
            padding: 1rem 1.25rem;
            padding-top: max(1rem, env(safe-area-inset-top));
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: var(--shadow-md);
        }

        .header-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .header-title { font-size: 1.25rem; font-weight: 600; }
        .header-subtitle { font-size: 0.75rem; opacity: 0.85; margin-top: 2px; }

        .header-avatar {
            width: 40px; height: 40px; border-radius: 50%;
            background: rgba(255,255,255,0.2);
            display: flex; align-items: center; justify-content: center;
            font-weight: 600; font-size: 1rem;
            border: 2px solid rgba(255,255,255,0.3);
        }

        .page-content { padding: 1rem 1.25rem; }

        .bottom-nav {
            position: fixed; bottom: 0; left: 0; right: 0;
            background: var(--white);
            display: flex; justify-content: space-around; align-items: flex-end;
            height: calc(var(--nav-height) + 8px);
            padding-bottom: max(8px, env(safe-area-inset-bottom));
            box-shadow: 0 -2px 12px rgba(0,0,0,0.08);
            z-index: 100;
            border-top: 1px solid var(--gray-200);
        }

        .nav-item {
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            text-decoration: none; color: var(--gray-400);
            font-size: 0.5625rem; font-weight: 500;
            padding: 0.5rem 0.5rem; border-radius: 8px;
            transition: all 0.2s; min-width: 52px; gap: 2px;
            -webkit-tap-highlight-color: transparent;
        }

        .nav-item svg { width: 20px; height: 20px; transition: all 0.2s; }
        .nav-item.active { color: var(--primary-light); }
        .nav-item.active svg { transform: scale(1.1); }
        .nav-item:active { transform: scale(0.92); }

        .nav-center {
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            text-decoration: none; color: var(--white);
            font-size: 0.5625rem; font-weight: 600;
            padding: 0; min-width: 52px; gap: 2px;
            -webkit-tap-highlight-color: transparent;
            margin-top: -18px;
        }

        .nav-center-icon {
            width: 52px; height: 52px; border-radius: 50%;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-accent) 100%);
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 4px 16px rgba(13, 59, 18, 0.35);
            transition: all 0.2s;
        }

        .nav-center:active .nav-center-icon { transform: scale(0.92); }
        .nav-center svg { width: 24px; height: 24px; color: var(--white); }
        .nav-center span { color: var(--primary-light); margin-top: 2px; }

        .card {
            background: var(--white); border-radius: var(--radius);
            padding: 1.25rem; box-shadow: var(--shadow-sm);
            margin-bottom: 1rem; border: 1px solid var(--gray-200);
        }

        .card-header {
            font-size: 0.8125rem; font-weight: 600; color: var(--gray-500);
            text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 1rem;
        }

        .stat-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; }

        .stat-card {
            background: var(--white); border-radius: var(--radius);
            padding: 1rem; box-shadow: var(--shadow-sm);
            border: 1px solid var(--gray-200); text-align: center;
        }

        .stat-icon {
            width: 44px; height: 44px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 0.5rem;
        }

        .stat-icon svg { width: 22px; height: 22px; color: var(--white); }
        .stat-value { font-size: 1.5rem; font-weight: 700; color: var(--gray-900); line-height: 1.2; }
        .stat-label { font-size: 0.6875rem; color: var(--gray-500); margin-top: 2px; }

        .badge {
            display: inline-flex; align-items: center;
            padding: 0.25rem 0.625rem; border-radius: 20px;
            font-size: 0.6875rem; font-weight: 600;
        }

        .badge-success { background: #E8F5E9; color: var(--success); }
        .badge-warning { background: #FFF8E1; color: #E65100; }
        .badge-danger { background: #FFEBEE; color: var(--danger); }
        .badge-info { background: #E3F2FD; color: var(--info); }

        .list-item {
            display: flex; align-items: center; gap: 0.875rem;
            padding: 0.875rem 0; border-bottom: 1px solid var(--gray-100);
        }
        .list-item:last-child { border-bottom: none; }

        .list-icon {
            width: 40px; height: 40px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .list-icon svg { width: 20px; height: 20px; color: var(--white); }

        .list-content { flex: 1; min-width: 0; }

        .list-title {
            font-size: 0.875rem; font-weight: 500; color: var(--gray-900);
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .list-subtitle { font-size: 0.75rem; color: var(--gray-500); margin-top: 1px; }
        .list-amount { font-size: 0.875rem; font-weight: 600; text-align: right; white-space: nowrap; }

        .empty-state { text-align: center; padding: 3rem 1rem; color: var(--gray-400); }
        .empty-state svg { width: 48px; height: 48px; margin-bottom: 1rem; opacity: 0.5; }
        .empty-state p { font-size: 0.875rem; }

        .profile-row {
            display: flex; justify-content: space-between; align-items: flex-start;
            padding: 0.75rem 0; border-bottom: 1px solid var(--gray-100);
        }
        .profile-row:last-child { border-bottom: none; }
        .profile-label { font-size: 0.75rem; color: var(--gray-500); font-weight: 500; }
        .profile-value {
            font-size: 0.875rem; font-weight: 500; color: var(--gray-900);
            text-align: right; max-width: 60%; word-break: break-word;
        }

        .btn-logout {
            display: flex; align-items: center; justify-content: center; gap: 0.5rem;
            width: 100%; padding: 0.875rem; background: var(--white); color: var(--danger);
            border: 2px solid #FFCDD2; border-radius: var(--radius);
            font-family: 'Poppins', sans-serif; font-size: 0.9375rem; font-weight: 600;
            cursor: pointer; transition: all 0.2s; margin-top: 0.5rem;
        }
        .btn-logout:active { background: #FFEBEE; transform: scale(0.98); }
        .btn-logout svg { width: 20px; height: 20px; }

        .admin-card {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 50%, var(--primary-accent) 100%);
            color: var(--white); border-radius: var(--radius-lg);
            padding: 1.25rem; margin-bottom: 1rem; position: relative; overflow: hidden;
        }
        .admin-card::after {
            content: ''; position: absolute; top: -30px; right: -30px;
            width: 100px; height: 100px;
            background: rgba(255,255,255,0.08); border-radius: 50%;
        }
        .admin-card::before {
            content: ''; position: absolute; bottom: -20px; left: -20px;
            width: 80px; height: 80px;
            background: rgba(255,255,255,0.05); border-radius: 50%;
        }
        .admin-card-name { font-size: 1.125rem; font-weight: 600; }
        .admin-card-role { font-size: 0.75rem; opacity: 0.8; margin-top: 2px; }
        .admin-card-masjid { font-size: 0.75rem; opacity: 0.7; margin-top: 0.5rem; }
        .admin-badge {
            display: inline-flex; align-items: center; gap: 4px;
            background: rgba(255,255,255,0.2); padding: 0.2rem 0.5rem;
            border-radius: 20px; font-size: 0.6875rem; font-weight: 600; margin-top: 0.75rem;
        }
        .admin-badge .dot { width: 6px; height: 6px; border-radius: 50%; background: #FFD54F; }

        .search-box {
            width: 100%; padding: 0.75rem 1rem 0.75rem 2.5rem;
            border: 2px solid var(--gray-200); border-radius: var(--radius);
            font-family: 'Poppins', sans-serif; font-size: 0.875rem;
            background: var(--white); color: var(--gray-900);
            margin-bottom: 1rem;
        }
        .search-box:focus { outline: none; border-color: var(--primary-accent); }
        .search-wrap { position: relative; }
        .search-wrap svg {
            position: absolute; left: 0.75rem; top: 50%; transform: translateY(-50%);
            width: 18px; height: 18px; color: var(--gray-400); pointer-events: none;
        }

        .btn-view {
            display: inline-flex; align-items: center; justify-content: center;
            width: 32px; height: 32px; border-radius: 8px;
            background: var(--gray-100); color: var(--gray-500);
            border: none; cursor: pointer; transition: all 0.2s; flex-shrink: 0;
            text-decoration: none;
        }
        .btn-view:active { transform: scale(0.9); background: var(--gray-200); }
        .btn-view svg { width: 16px; height: 16px; }

        .alert-success {
            background: #E8F5E9; color: var(--success); padding: 0.75rem 1rem;
            border-radius: var(--radius); font-size: 0.875rem; font-weight: 500;
            margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;
        }
        .alert-success svg { width: 18px; height: 18px; flex-shrink: 0; }

        .btn-primary {
            display: flex; align-items: center; justify-content: center; gap: 0.5rem;
            width: 100%; padding: 0.875rem;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-accent) 100%);
            color: var(--white); border: none; border-radius: var(--radius);
            font-family: 'Poppins', sans-serif; font-size: 0.9375rem; font-weight: 600;
            cursor: pointer; transition: all 0.2s;
        }
        .btn-primary:active { transform: scale(0.98); opacity: 0.9; }
        .btn-primary svg { width: 20px; height: 20px; }

        .btn-danger-sm {
            display: inline-flex; align-items: center; justify-content: center;
            width: 28px; height: 28px; border-radius: 6px;
            background: #FFEBEE; color: var(--danger);
            border: none; cursor: pointer; transition: all 0.2s; flex-shrink: 0;
            text-decoration: none;
        }
        .btn-danger-sm:active { transform: scale(0.9); }
        .btn-danger-sm svg { width: 14px; height: 14px; }

        .btn-copy {
            display: inline-flex; align-items: center; justify-content: center;
            width: 28px; height: 28px; border-radius: 6px;
            background: #E3F2FD; color: var(--info);
            border: none; cursor: pointer; transition: all 0.2s; flex-shrink: 0;
        }
        .btn-copy:active { transform: scale(0.9); }
        .btn-copy svg { width: 14px; height: 14px; }

        .form-group { margin-bottom: 1rem; }
        .form-label { display: block; font-size: 0.8125rem; font-weight: 500; color: var(--gray-700); margin-bottom: 0.375rem; }
        .form-input {
            width: 100%; padding: 0.75rem 1rem;
            border: 2px solid var(--gray-200); border-radius: var(--radius);
            font-family: 'Poppins', sans-serif; font-size: 0.875rem;
            background: var(--white); color: var(--gray-900);
        }
        .form-input:focus { outline: none; border-color: var(--primary-accent); }

        @media (min-width: 480px) {
            body { max-width: 480px; margin: 0 auto; }
            .bottom-nav { max-width: 480px; left: 50%; transform: translateX(-50%); }
        }
    </style>
    @stack('styles')
</head>
<body>
    <header class="app-header">
        @yield('header')
    </header>

    <main class="page-content">
        @yield('content')
    </main>

    <nav class="bottom-nav">
        <a href="{{ route('admin.dashboard') }}" class="nav-item {{ $activeMenu === 'home' ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="{{ $activeMenu === 'home' ? 2.5 : 2 }}" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
            </svg>
            Utama
        </a>
        <a href="{{ route('admin.members') }}" class="nav-item {{ $activeMenu === 'members' ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="{{ $activeMenu === 'members' ? 2.5 : 2 }}" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
            </svg>
            Ahli
        </a>
        <a href="{{ route('admin.payments') }}" class="nav-center {{ $activeMenu === 'payments' ? 'active' : '' }}">
            <div class="nav-center-icon">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <span>Bayaran</span>
        </a>
        <a href="{{ route('admin.magic-links') }}" class="nav-item {{ $activeMenu === 'create' ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="{{ $activeMenu === 'create' ? 2.5 : 2 }}" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
            </svg>
            Daftar
        </a>
        <a href="{{ route('admin.profile') }}" class="nav-item {{ $activeMenu === 'profile' ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="{{ $activeMenu === 'profile' ? 2.5 : 2 }}" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            Profil
        </a>
    </nav>
</body>
</html>
