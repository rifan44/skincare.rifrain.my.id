@php
    $sidebarSetting = $appSetting;
    $sidebarName = $sidebarSetting?->store_name ?: 'Skincare POS';
    $sidebarInitials = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($sidebarName, 0, 2));
    $sidebarUser = auth()->user();
    $isAdmin = $sidebarUser->role === 'admin';
    $sidebarLink = fn (...$routes) => request()->routeIs(...$routes) ? 'is-active' : '';
    $roleLabel = $isAdmin ? 'Administrator' : 'Kasir';
@endphp

<aside class="app-sidebar" id="appSidebar" aria-label="Navigasi utama">
    <div class="sidebar-brand">
        <a href="{{ route($isAdmin ? 'dashboard.index' : 'pos.index') }}" class="sidebar-brand-link" aria-label="{{ $sidebarName }} — beranda">
            @if($sidebarSetting?->logo)
                <img src="{{ '/storage/'.$sidebarSetting->logo }}" class="sidebar-logo" alt="">
            @else
                <span class="sidebar-logo sidebar-logo-placeholder" aria-hidden="true">{{ $sidebarInitials }}</span>
            @endif
            <span class="sidebar-brand-copy">
                <strong>{{ $sidebarName }}</strong>
                <small>Point of Sale</small>
            </span>
        </a>
        <button type="button" class="sidebar-mobile-close" data-sidebar-close aria-label="Tutup menu">
            <i class="fas fa-times" aria-hidden="true"></i>
        </button>
    </div>

    <a class="sidebar-account" href="{{ route('profile.edit') }}" aria-label="Profil {{ $sidebarUser->name }}">
        <span class="sidebar-avatar" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($sidebarUser->name, 0, 1)) }}</span>
        <span class="sidebar-user-copy">
            <strong>{{ $sidebarUser->name }}</strong>
            <small>{{ $roleLabel }}</small>
        </span>
        <i class="fas fa-chevron-right sidebar-account-chevron" aria-hidden="true"></i>
    </a>

    <nav class="sidebar-nav" aria-label="Menu aplikasi">
        <div class="sidebar-group">
            <span class="sidebar-section-label">Ruang kerja</span>
            @if($isAdmin)
                <a class="sidebar-link {{ $sidebarLink('dashboard.*') }}" href="{{ route('dashboard.index') }}" @if(request()->routeIs('dashboard.*')) aria-current="page" @endif>
                    <i class="fas fa-chart-pie" aria-hidden="true"></i><span>Dashboard</span>
                </a>
            @endif
            <a class="sidebar-link {{ $sidebarLink('pos.*') }}" href="{{ route('pos.index') }}" @if(request()->routeIs('pos.*')) aria-current="page" @endif>
                <i class="fas fa-cash-register" aria-hidden="true"></i><span>Kasir</span><span class="sidebar-link-hint">POS</span>
            </a>
            <a class="sidebar-link {{ $sidebarLink('history.*') }}" href="{{ route('history.index') }}" @if(request()->routeIs('history.*')) aria-current="page" @endif>
                <i class="fas fa-clock-rotate-left" aria-hidden="true"></i><span>Riwayat transaksi</span>
            </a>
        </div>

        @if($isAdmin)
            <div class="sidebar-group">
                <span class="sidebar-section-label">Katalog</span>
                <a class="sidebar-link {{ $sidebarLink('catalog.*') }}" href="{{ route('catalog.index') }}" @if(request()->routeIs('catalog.*')) aria-current="page" @endif>
                    <i class="fas fa-table-cells" aria-hidden="true"></i><span>Ringkasan katalog</span>
                </a>
                <a class="sidebar-link {{ $sidebarLink('products.*') }}" href="{{ route('products.index') }}" @if(request()->routeIs('products.*')) aria-current="page" @endif>
                    <i class="fas fa-box-open" aria-hidden="true"></i><span>Produk</span>
                </a>
                <a class="sidebar-link {{ $sidebarLink('categories.*') }}" href="{{ route('categories.index') }}" @if(request()->routeIs('categories.*')) aria-current="page" @endif>
                    <i class="fas fa-tags" aria-hidden="true"></i><span>Kategori & merek</span>
                </a>
            </div>

            <div class="sidebar-group">
                <span class="sidebar-section-label">Persediaan</span>
                <a class="sidebar-link {{ $sidebarLink('inventory.*') }}" href="{{ route('inventory.index') }}" @if(request()->routeIs('inventory.*')) aria-current="page" @endif>
                    <i class="fas fa-boxes-stacked" aria-hidden="true"></i><span>Ringkasan stok</span>
                </a>
                <a class="sidebar-link {{ $sidebarLink('purchases.*') }}" href="{{ route('purchases.index') }}" @if(request()->routeIs('purchases.*')) aria-current="page" @endif>
                    <i class="fas fa-truck-ramp-box" aria-hidden="true"></i><span>Pembelian</span>
                </a>
                <a class="sidebar-link {{ $sidebarLink('suppliers.*') }}" href="{{ route('suppliers.index') }}" @if(request()->routeIs('suppliers.*')) aria-current="page" @endif>
                    <i class="fas fa-truck" aria-hidden="true"></i><span>Pemasok</span>
                </a>
                <a class="sidebar-link {{ $sidebarLink('stock-movements.*', 'stock-adjustments.*') }}" href="{{ route('stock-movements.index') }}" @if(request()->routeIs('stock-movements.*', 'stock-adjustments.*')) aria-current="page" @endif>
                    <i class="fas fa-arrow-right-arrow-left" aria-hidden="true"></i><span>Mutasi & penyesuaian</span>
                </a>
            </div>

            <div class="sidebar-group">
                <span class="sidebar-section-label">Keuangan & pelanggan</span>
                <a class="sidebar-link {{ $sidebarLink('finance.*') }}" href="{{ route('finance.index') }}" @if(request()->routeIs('finance.*')) aria-current="page" @endif>
                    <i class="fas fa-wallet" aria-hidden="true"></i><span>Ringkasan keuangan</span>
                </a>
                <a class="sidebar-link {{ $sidebarLink('reports.*') }}" href="{{ route('reports.index') }}" @if(request()->routeIs('reports.*')) aria-current="page" @endif>
                    <i class="fas fa-chart-column" aria-hidden="true"></i><span>Laporan</span>
                </a>
                <a class="sidebar-link {{ $sidebarLink('debts.*') }}" href="{{ route('debts.index') }}" @if(request()->routeIs('debts.*')) aria-current="page" @endif>
                    <i class="fas fa-file-invoice-dollar" aria-hidden="true"></i><span>Utang & piutang</span>
                </a>
                <a class="sidebar-link {{ $sidebarLink('customers.*') }}" href="{{ route('customers.index') }}" @if(request()->routeIs('customers.*')) aria-current="page" @endif>
                    <i class="fas fa-user-group" aria-hidden="true"></i><span>Pelanggan</span>
                </a>
            </div>

            <div class="sidebar-group">
                <span class="sidebar-section-label">Administrasi</span>
                <a class="sidebar-link {{ $sidebarLink('users.*') }}" href="{{ route('users.index') }}" @if(request()->routeIs('users.*')) aria-current="page" @endif>
                    <i class="fas fa-users" aria-hidden="true"></i><span>Pengguna</span>
                </a>
                <a class="sidebar-link {{ $sidebarLink('settings.*') }}" href="{{ route('settings.index') }}" @if(request()->routeIs('settings.*')) aria-current="page" @endif>
                    <i class="fas fa-gear" aria-hidden="true"></i><span>Pengaturan toko</span>
                </a>
            </div>
        @endif
    </nav>

    <div class="sidebar-bottom">
        <button type="button" class="sidebar-action" data-install-app>
            <i class="fas fa-mobile-screen-button" aria-hidden="true"></i><span>Pasang aplikasi</span>
        </button>
        <button type="button" class="sidebar-action" data-theme-toggle aria-label="Ganti tema tampilan">
            <i class="fas fa-moon" data-theme-icon aria-hidden="true"></i><span>Tema tampilan</span>
        </button>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sidebar-action sidebar-logout">
                <i class="fas fa-arrow-right-from-bracket" aria-hidden="true"></i><span>Keluar</span>
            </button>
        </form>
    </div>
</aside>

<style>
    .app-shell { min-height: 100vh; }
    .app-sidebar {
        --sidebar-ink: #302b29;
        --sidebar-muted: #817774;
        --sidebar-line: #eee8e4;
        position: fixed;
        z-index: 1040;
        inset: 0 auto 0 0;
        display: flex;
        width: 276px;
        flex-direction: column;
        padding: 1rem .85rem .8rem;
        border-right: 1px solid var(--sidebar-line);
        background: var(--card-bg);
        color: var(--sidebar-ink);
        box-shadow: 0 0 24px rgba(59, 51, 49, .035);
        transition: transform .22s ease;
    }
    .sidebar-brand { display: flex; min-height: 58px; align-items: center; justify-content: space-between; gap: .5rem; padding: 0 .35rem .8rem; border-bottom: 1px solid var(--sidebar-line); }
    .sidebar-brand-link { display: flex; min-width: 0; align-items: center; gap: .7rem; color: var(--sidebar-ink); text-decoration: none; }
    .sidebar-logo { width: 40px; height: 40px; flex: 0 0 40px; border: 1px solid var(--sidebar-line); border-radius: 12px; background: #fff; object-fit: contain; }
    .sidebar-logo-placeholder { display: grid; place-items: center; border: 0; background: var(--primary-color); color: #fff; font-size: .78rem; font-weight: 800; }
    .sidebar-brand-copy, .sidebar-user-copy { display: grid; min-width: 0; }
    .sidebar-brand-copy strong { overflow: hidden; color: var(--sidebar-ink); font-size: .87rem; font-weight: 750; text-overflow: ellipsis; white-space: nowrap; }
    .sidebar-brand-copy small, .sidebar-user-copy small { color: var(--sidebar-muted); font-size: .71rem; }
    .sidebar-mobile-close { display: none; width: 34px; height: 34px; align-items: center; justify-content: center; border: 1px solid var(--sidebar-line); border-radius: 9px; background: transparent; color: var(--sidebar-muted); }
    .sidebar-account { display: flex; min-width: 0; align-items: center; gap: .7rem; padding: .75rem .65rem; margin: .75rem 0 .45rem; border: 1px solid var(--sidebar-line); border-radius: 12px; background: color-mix(in srgb, var(--card-bg) 93%, var(--primary-color)); color: inherit; text-decoration: none; transition: border-color .15s ease, background .15s ease; }
    .sidebar-account:hover { border-color: color-mix(in srgb, var(--primary-color) 35%, var(--sidebar-line)); background: color-mix(in srgb, var(--card-bg) 88%, var(--primary-color)); }
    .sidebar-avatar { display: grid; width: 36px; height: 36px; flex: 0 0 36px; place-items: center; border-radius: 10px; background: color-mix(in srgb, var(--primary-color) 17%, white); color: var(--primary-color); font-size: .88rem; font-weight: 750; }
    .sidebar-user-copy { flex: 1; }
    .sidebar-user-copy strong { overflow: hidden; color: var(--sidebar-ink); font-size: .79rem; font-weight: 700; text-overflow: ellipsis; white-space: nowrap; }
    .sidebar-account-chevron { color: #aaa09b; font-size: .68rem; }
    .sidebar-nav { flex: 1 1 auto; overflow-x: hidden; overflow-y: auto; padding: .1rem .1rem .8rem; scrollbar-color: #d8cfca transparent; scrollbar-width: thin; }
    .sidebar-group + .sidebar-group { margin-top: .85rem; }
    .sidebar-section-label { display: block; padding: .5rem .65rem .35rem; color: #9a8f8b; font-size: .64rem; font-weight: 750; letter-spacing: .09em; text-transform: uppercase; }
    .sidebar-link, .sidebar-action { position: relative; display: flex; width: 100%; min-height: 39px; align-items: center; gap: .7rem; padding: .55rem .65rem; margin: .12rem 0; border: 0; border-radius: 9px; background: transparent; color: var(--sidebar-muted); font-size: .79rem; font-weight: 550; text-align: left; text-decoration: none; transition: color .15s ease, background .15s ease; }
    .sidebar-link i, .sidebar-action i { width: 1.15rem; flex: 0 0 1.15rem; color: #a39893; font-size: .9rem; text-align: center; transition: color .15s ease; }
    .sidebar-link:hover, .sidebar-action:hover { background: #f8f5f3; color: var(--sidebar-ink); }
    .sidebar-link:hover i, .sidebar-action:hover i { color: var(--primary-color); }
    .sidebar-link.is-active { background: color-mix(in srgb, var(--primary-color) 12%, var(--card-bg)); color: var(--primary-color); font-weight: 700; }
    .sidebar-link.is-active::before { position: absolute; inset: 8px auto 8px 0; width: 3px; border-radius: 0 4px 4px 0; background: var(--primary-color); content: ''; }
    .sidebar-link.is-active i { color: var(--primary-color); }
    .sidebar-link-hint { margin-left: auto; color: #aaa09b; font-size: .63rem; font-weight: 700; letter-spacing: .05em; }
    .sidebar-bottom { flex: 0 0 auto; padding: .55rem .1rem 0; border-top: 1px solid var(--sidebar-line); }
    .sidebar-bottom form { margin: 0; }
    .sidebar-action { min-height: 37px; margin: .08rem 0; cursor: pointer; }
    .sidebar-logout { color: #a34e4b; }
    .sidebar-logout i { color: inherit; }
    .sidebar-logout:hover { background: #fbefee; color: #963f3c; }
    .app-main { min-height: 100vh; margin-left: 276px; }
    .app-mobile-header { display: none; }
    .app-sidebar-backdrop { display: none; }
    @media (max-width: 991.98px) {
        .app-sidebar { transform: translateX(-105%); box-shadow: 1rem 0 3rem rgba(0,0,0,.14); }
        .app-sidebar.is-open { transform: translateX(0); }
        .sidebar-mobile-close { display: inline-flex; }
        .app-main { margin-left: 0; }
        .app-mobile-header { position: sticky; z-index: 1020; top: 0; display: flex; min-height: 58px; align-items: center; justify-content: space-between; gap: .7rem; padding: .55rem 1rem; border-bottom: 1px solid var(--border-color); background: color-mix(in srgb, var(--card-bg) 95%, transparent); color: var(--text-dark); }
        .app-mobile-header > span { flex: 1; }
        .app-sidebar-backdrop.is-visible { position: fixed; z-index: 1030; inset: 0; display: block; border: 0; background: rgba(24,20,19,.42); }
        body.sidebar-open { overflow: hidden; }
    }
</style>
