@php
    $sidebarSetting = $appSetting;
    $sidebarName = $sidebarSetting?->store_name ?: 'Skincare POS';
    $sidebarInitials = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($sidebarName, 0, 2));
    $sidebarLink = fn (string $route) => request()->routeIs($route) ? 'is-active' : '';
@endphp

<aside class="app-sidebar" id="appSidebar" aria-label="Navigasi utama">
    <div class="sidebar-brand">
        <a href="{{ route(auth()->user()->role === 'admin' ? 'dashboard.index' : 'pos.index') }}" class="sidebar-brand-link">
            @if($sidebarSetting?->logo)
                <img src="{{ asset('storage/'.$sidebarSetting->logo) }}" class="sidebar-logo" alt="Logo {{ $sidebarName }}">
            @else
                <span class="sidebar-logo sidebar-logo-placeholder">{{ $sidebarInitials }}</span>
            @endif
            <span class="sidebar-brand-copy"><strong>{{ $sidebarName }}</strong><small>Point of Sale</small></span>
        </a>
        <button type="button" class="sidebar-mobile-close" data-sidebar-close aria-label="Tutup menu"><i class="fas fa-times"></i></button>
    </div>

    <div class="sidebar-user">
        <span class="sidebar-avatar"><i class="fas fa-user"></i></span>
        <span class="sidebar-user-copy"><strong>{{ auth()->user()->name }}</strong><small>{{ ucfirst(auth()->user()->role) }}</small></span>
    </div>

    <nav class="sidebar-nav">
        <span class="sidebar-section-label">Menu utama</span>
        @if(auth()->user()->role === 'admin')
            <a class="sidebar-link {{ $sidebarLink('dashboard.*') }}" href="{{ route('dashboard.index') }}"><i class="fas fa-chart-pie"></i><span>Dashboard</span></a>
            <a class="sidebar-link {{ $sidebarLink('categories.*') }}" href="{{ route('categories.index') }}"><i class="fas fa-layer-group"></i><span>Kategori & Merek</span></a>
            <a class="sidebar-link {{ $sidebarLink('products.*') }}" href="{{ route('products.index') }}"><i class="fas fa-box-open"></i><span>Produk</span></a>
            <a class="sidebar-link {{ $sidebarLink('stock-movements.*') }}" href="{{ route('stock-movements.index') }}"><i class="fas fa-boxes-stacked"></i><span>Mutasi Stok</span></a>
            <a class="sidebar-link {{ $sidebarLink('reports.*') }}" href="{{ route('reports.index') }}"><i class="fas fa-file-invoice-dollar"></i><span>Laporan</span></a>
        @endif
        <a class="sidebar-link {{ $sidebarLink('pos.*') }}" href="{{ route('pos.index') }}"><i class="fas fa-cash-register"></i><span>Kasir / POS</span></a>
        <a class="sidebar-link {{ $sidebarLink('history.*') }}" href="{{ route('history.index') }}"><i class="fas fa-clock-rotate-left"></i><span>Riwayat Transaksi</span></a>

        @if(auth()->user()->role === 'admin')
            <span class="sidebar-section-label sidebar-section-spaced">Pengelolaan</span>
            <a class="sidebar-link {{ $sidebarLink('users.*') }}" href="{{ route('users.index') }}"><i class="fas fa-users"></i><span>Pegawai</span></a>
            <a class="sidebar-link {{ $sidebarLink('settings.*') }}" href="{{ route('settings.index') }}"><i class="fas fa-gear"></i><span>Pengaturan</span></a>
        @endif
    </nav>

    <div class="sidebar-bottom">
        <button type="button" class="sidebar-action" data-install-app><i class="fas fa-mobile-screen-button"></i><span>Pasang aplikasi</span></button>
        <a class="sidebar-action" href="{{ route('profile.edit') }}"><i class="fas fa-user-pen"></i><span>Profil akun</span></a>
        <button type="button" class="sidebar-action" data-theme-toggle aria-label="Gunakan tema gelap"><i class="fas fa-moon" data-theme-icon></i><span>Tema tampilan</span></button>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sidebar-action sidebar-logout"><i class="fas fa-arrow-right-from-bracket"></i><span>Keluar</span></button>
        </form>
    </div>
</aside>

<style>
    .app-shell { min-height: 100vh; }
    .app-sidebar { position: fixed; z-index: 1040; inset: 0 auto 0 0; display: flex; width: 270px; flex-direction: column; padding: 1.1rem .85rem; border-right: 1px solid var(--border-color); background: var(--card-bg); transition: transform .22s ease; }
    .sidebar-brand { display: flex; align-items: center; justify-content: space-between; gap: .5rem; padding: .25rem .4rem 1rem; border-bottom: 1px solid var(--border-color); }
    .sidebar-brand-link { display: flex; min-width: 0; align-items: center; gap: .75rem; color: var(--text-dark); text-decoration: none; }
    .sidebar-logo { width: 42px; height: 42px; flex: 0 0 42px; border-radius: 13px; object-fit: cover; }
    .sidebar-logo-placeholder { display: grid; place-items: center; background: var(--primary-color); color: #fff; font-weight: 800; }
    .sidebar-brand-copy, .sidebar-user-copy { display: grid; min-width: 0; }
    .sidebar-brand-copy strong, .sidebar-user-copy strong { overflow: hidden; color: var(--text-dark); font-size: .88rem; text-overflow: ellipsis; white-space: nowrap; }
    .sidebar-brand-copy small, .sidebar-user-copy small { color: var(--text-muted); font-size: .72rem; }
    .sidebar-mobile-close { display: none; border: 0; background: transparent; color: var(--text-muted); }
    .sidebar-user { display: flex; align-items: center; gap: .7rem; padding: 1rem .55rem; margin: .55rem 0 .35rem; border-bottom: 1px solid var(--border-color); }
    .sidebar-avatar { display: grid; width: 38px; height: 38px; flex: 0 0 38px; place-items: center; border-radius: 50%; background: color-mix(in srgb, var(--primary-color) 14%, white); color: var(--primary-color); }
    .sidebar-nav { flex: 1 1 auto; overflow-y: auto; padding: .2rem .15rem; }
    .sidebar-section-label { display: block; padding: .7rem .65rem .4rem; color: var(--text-muted); font-size: .66rem; font-weight: 800; letter-spacing: .1em; text-transform: uppercase; }
    .sidebar-section-spaced { margin-top: .7rem; }
    .sidebar-link, .sidebar-action { display: flex; width: 100%; min-height: 43px; align-items: center; gap: .75rem; padding: .62rem .72rem; margin: .18rem 0; border: 0; border-radius: .8rem; background: transparent; color: var(--text-muted); font-size: .84rem; font-weight: 600; text-align: left; text-decoration: none; transition: background .15s ease, color .15s ease; }
    .sidebar-link i, .sidebar-action i { width: 1.15rem; color: var(--primary-color); text-align: center; }
    .sidebar-link:hover, .sidebar-action:hover, .sidebar-link.is-active { background: color-mix(in srgb, var(--primary-color) 10%, var(--card-bg)); color: var(--primary-color); }
    .sidebar-bottom { padding-top: .55rem; border-top: 1px solid var(--border-color); }
    .sidebar-bottom form { margin: 0; }
    .sidebar-logout { color: #a94442; }
    .sidebar-logout i { color: inherit; }
    .app-main { min-height: 100vh; margin-left: 270px; }
    .app-mobile-header { display: none; }
    .app-sidebar-backdrop { display: none; }
    @media (max-width: 991.98px) {
        .app-sidebar { transform: translateX(-105%); box-shadow: 1rem 0 3rem rgba(0,0,0,.12); }
        .app-sidebar.is-open { transform: translateX(0); }
        .sidebar-mobile-close { display: inline-flex; align-items: center; justify-content: center; width: 36px; height: 36px; }
        .app-main { margin-left: 0; }
        .app-mobile-header { position: sticky; z-index: 1020; top: 0; display: flex; min-height: 58px; align-items: center; justify-content: space-between; gap: .7rem; padding: .55rem 1rem; border-bottom: 1px solid var(--border-color); background: color-mix(in srgb, var(--card-bg) 95%, transparent); color: var(--text-dark); }
        .app-mobile-header > span { flex: 1; }
        .app-sidebar-backdrop.is-visible { position: fixed; z-index: 1030; inset: 0; display: block; border: 0; background: rgba(24,20,19,.42); }
        body.sidebar-open { overflow: hidden; }
    }
</style>
