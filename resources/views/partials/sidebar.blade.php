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
        <div class="sidebar-tools">
            <button type="button" class="sidebar-tool sidebar-tool-theme" data-theme-toggle aria-label="Ganti tema tampilan" title="Ganti tema tampilan">
                <i class="fas fa-moon" data-theme-icon aria-hidden="true"></i>
            </button>
            <button type="button" class="sidebar-tool sidebar-tool-collapse" data-sidebar-collapse aria-label="Ciutkan sidebar" title="Ciutkan sidebar">
                <i class="fas fa-angles-left" aria-hidden="true"></i>
            </button>
            <button type="button" class="sidebar-tool sidebar-tool-hide" data-sidebar-hide aria-label="Sembunyikan sidebar" title="Sembunyikan sidebar">
                <i class="fas fa-eye-slash" aria-hidden="true"></i>
            </button>
            <button type="button" class="sidebar-tool sidebar-mobile-close" data-sidebar-close aria-label="Tutup menu">
                <i class="fas fa-times" aria-hidden="true"></i>
            </button>
        </div>
    </div>

    <a class="sidebar-account" href="{{ route('profile.edit') }}" aria-label="Profil {{ $sidebarUser->name }}" title="Profil akun">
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
                <a class="sidebar-link {{ $sidebarLink('dashboard.*') }}" href="{{ route('dashboard.index') }}" title="Dashboard" @if(request()->routeIs('dashboard.*')) aria-current="page" @endif>
                    <i class="fas fa-chart-pie" aria-hidden="true"></i><span>Dashboard</span>
                </a>
            @endif
            <a class="sidebar-link {{ $sidebarLink('pos.*') }}" href="{{ route('pos.index') }}" title="Kasir" @if(request()->routeIs('pos.*')) aria-current="page" @endif>
                <i class="fas fa-cash-register" aria-hidden="true"></i><span>Kasir</span><span class="sidebar-link-hint">POS</span>
            </a>
            <a class="sidebar-link {{ $sidebarLink('history.*') }}" href="{{ route('history.index') }}" title="Riwayat transaksi" @if(request()->routeIs('history.*')) aria-current="page" @endif>
                <i class="fas fa-clock-rotate-left" aria-hidden="true"></i><span>Riwayat transaksi</span>
            </a>
        </div>

        @if($isAdmin)
            <div class="sidebar-group">
                <span class="sidebar-section-label">Katalog</span>
                <a class="sidebar-link {{ $sidebarLink('catalog.*') }}" href="{{ route('catalog.index') }}" title="Ringkasan katalog" @if(request()->routeIs('catalog.*')) aria-current="page" @endif>
                    <i class="fas fa-table-cells" aria-hidden="true"></i><span>Ringkasan katalog</span>
                </a>
                <a class="sidebar-link {{ $sidebarLink('products.*') }}" href="{{ route('products.index') }}" title="Produk" @if(request()->routeIs('products.*')) aria-current="page" @endif>
                    <i class="fas fa-box-open" aria-hidden="true"></i><span>Produk</span>
                </a>
                <a class="sidebar-link {{ $sidebarLink('categories.*') }}" href="{{ route('categories.index') }}" title="Kategori dan merek" @if(request()->routeIs('categories.*')) aria-current="page" @endif>
                    <i class="fas fa-tags" aria-hidden="true"></i><span>Kategori & merek</span>
                </a>
            </div>

            <div class="sidebar-group">
                <span class="sidebar-section-label">Persediaan</span>
                <a class="sidebar-link {{ $sidebarLink('inventory.*') }}" href="{{ route('inventory.index') }}" title="Ringkasan stok" @if(request()->routeIs('inventory.*')) aria-current="page" @endif>
                    <i class="fas fa-boxes-stacked" aria-hidden="true"></i><span>Ringkasan stok</span>
                </a>
                <a class="sidebar-link {{ $sidebarLink('purchases.*') }}" href="{{ route('purchases.index') }}" title="Pembelian" @if(request()->routeIs('purchases.*')) aria-current="page" @endif>
                    <i class="fas fa-truck-ramp-box" aria-hidden="true"></i><span>Pembelian</span>
                </a>
                <a class="sidebar-link {{ $sidebarLink('suppliers.*') }}" href="{{ route('suppliers.index') }}" title="Pemasok" @if(request()->routeIs('suppliers.*')) aria-current="page" @endif>
                    <i class="fas fa-truck" aria-hidden="true"></i><span>Pemasok</span>
                </a>
                <a class="sidebar-link {{ $sidebarLink('stock-movements.*', 'stock-adjustments.*') }}" href="{{ route('stock-movements.index') }}" title="Mutasi dan penyesuaian stok" @if(request()->routeIs('stock-movements.*', 'stock-adjustments.*')) aria-current="page" @endif>
                    <i class="fas fa-arrow-right-arrow-left" aria-hidden="true"></i><span>Mutasi & penyesuaian</span>
                </a>
            </div>

            <div class="sidebar-group">
                <span class="sidebar-section-label">Keuangan & pelanggan</span>
                <a class="sidebar-link {{ $sidebarLink('finance.*') }}" href="{{ route('finance.index') }}" title="Ringkasan keuangan" @if(request()->routeIs('finance.*')) aria-current="page" @endif>
                    <i class="fas fa-wallet" aria-hidden="true"></i><span>Ringkasan keuangan</span>
                </a>
                <a class="sidebar-link {{ $sidebarLink('reports.*') }}" href="{{ route('reports.index') }}" title="Laporan" @if(request()->routeIs('reports.*')) aria-current="page" @endif>
                    <i class="fas fa-chart-column" aria-hidden="true"></i><span>Laporan</span>
                </a>
                <a class="sidebar-link {{ $sidebarLink('debts.*') }}" href="{{ route('debts.index') }}" title="Utang dan piutang" @if(request()->routeIs('debts.*')) aria-current="page" @endif>
                    <i class="fas fa-file-invoice-dollar" aria-hidden="true"></i><span>Utang & piutang</span>
                </a>
                <a class="sidebar-link {{ $sidebarLink('customers.*') }}" href="{{ route('customers.index') }}" title="Pelanggan" @if(request()->routeIs('customers.*')) aria-current="page" @endif>
                    <i class="fas fa-user-group" aria-hidden="true"></i><span>Pelanggan</span>
                </a>
            </div>

            <div class="sidebar-group">
                <span class="sidebar-section-label">Administrasi</span>
                <a class="sidebar-link {{ $sidebarLink('users.*') }}" href="{{ route('users.index') }}" title="Pengguna" @if(request()->routeIs('users.*')) aria-current="page" @endif>
                    <i class="fas fa-users" aria-hidden="true"></i><span>Pengguna</span>
                </a>
                <a class="sidebar-link {{ $sidebarLink('settings.*') }}" href="{{ route('settings.index') }}" title="Pengaturan toko" @if(request()->routeIs('settings.*')) aria-current="page" @endif>
                    <i class="fas fa-gear" aria-hidden="true"></i><span>Pengaturan toko</span>
                </a>
            </div>
        @endif

        <div class="sidebar-group sidebar-utilities">
            <span class="sidebar-section-label">Aplikasi</span>
            <button type="button" class="sidebar-action" data-install-app title="Pasang aplikasi">
                <i class="fas fa-mobile-screen-button" aria-hidden="true"></i><span>Pasang aplikasi</span>
            </button>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sidebar-action sidebar-logout" title="Keluar">
                    <i class="fas fa-arrow-right-from-bracket" aria-hidden="true"></i><span>Keluar</span>
                </button>
            </form>
        </div>
    </nav>
</aside>

<button type="button" class="sidebar-restore" data-sidebar-open aria-label="Tampilkan sidebar" title="Tampilkan sidebar">
    <i class="fas fa-bars" aria-hidden="true"></i>
</button>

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
        transition: width .22s ease, transform .22s ease;
    }
    .sidebar-brand { display: flex; min-height: 58px; align-items: center; justify-content: space-between; gap: .4rem; padding: 0 .25rem .8rem; border-bottom: 1px solid var(--sidebar-line); }
    .sidebar-brand-link { display: flex; min-width: 0; align-items: center; gap: .7rem; color: var(--sidebar-ink); text-decoration: none; }
    .sidebar-logo { width: 40px; height: 40px; flex: 0 0 40px; border: 1px solid var(--sidebar-line); border-radius: 12px; background: #fff; object-fit: contain; }
    .sidebar-logo-placeholder { display: grid; place-items: center; border: 0; background: var(--primary-color); color: #fff; font-size: .78rem; font-weight: 800; }
    .sidebar-brand-copy, .sidebar-user-copy { display: grid; min-width: 0; }
    .sidebar-brand-copy strong { overflow: hidden; color: var(--sidebar-ink); font-size: .87rem; font-weight: 750; text-overflow: ellipsis; white-space: nowrap; }
    .sidebar-brand-copy small, .sidebar-user-copy small { color: var(--sidebar-muted); font-size: .71rem; }
    .sidebar-tools { display: flex; flex: 0 0 auto; align-items: center; gap: .12rem; }
    .sidebar-tool { display: inline-flex; width: 28px; height: 30px; align-items: center; justify-content: center; border: 0; border-radius: 8px; background: transparent; color: var(--sidebar-muted); font-size: .78rem; }
    .sidebar-tool:hover { background: #f8f5f3; color: var(--primary-color); }
    .sidebar-tool-theme { border: 1px solid var(--sidebar-line); }
    .sidebar-mobile-close { display: none; }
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
    .sidebar-action { min-height: 37px; margin: .08rem 0; cursor: pointer; }
    .sidebar-action.d-none { display: none !important; }
    .sidebar-utilities { padding-top: .55rem; border-top: 1px solid var(--sidebar-line); }
    .sidebar-logout { color: #a34e4b; }
    .sidebar-logout i { color: inherit; }
    .sidebar-logout:hover { background: #fbefee; color: #963f3c; }
    .app-main { min-height: 100vh; margin-left: 276px; transition: margin-left .22s ease; }
    .app-mobile-header { display: none; }
    .app-sidebar-backdrop { display: none; }
    .sidebar-restore { display: none; }
    .app-shell.is-sidebar-collapsed .app-sidebar { width: 76px; padding-right: .55rem; padding-left: .55rem; }
    .app-shell.is-sidebar-collapsed .app-main { margin-left: 76px; }
    .app-shell.is-sidebar-collapsed .sidebar-brand { justify-content: center; }
    .app-shell.is-sidebar-collapsed .sidebar-brand { flex-direction: column; gap: .45rem; padding-right: 0; padding-left: 0; }
    .app-shell.is-sidebar-collapsed .sidebar-brand-link { justify-content: center; }
    .app-shell.is-sidebar-collapsed .sidebar-brand-copy,
    .app-shell.is-sidebar-collapsed .sidebar-account .sidebar-user-copy,
    .app-shell.is-sidebar-collapsed .sidebar-account-chevron,
    .app-shell.is-sidebar-collapsed .sidebar-section-label,
    .app-shell.is-sidebar-collapsed .sidebar-link span,
    .app-shell.is-sidebar-collapsed .sidebar-action span,
    .app-shell.is-sidebar-collapsed .sidebar-tool-theme,
    .app-shell.is-sidebar-collapsed .sidebar-tool-hide { display: none; }
    .app-shell.is-sidebar-collapsed .sidebar-tools { flex-direction: row; gap: .2rem; }
    .app-shell.is-sidebar-collapsed .sidebar-tool-collapse { width: 30px; }
    .app-shell.is-sidebar-collapsed .sidebar-account { justify-content: center; padding: .5rem 0; border-color: transparent; background: transparent; }
    .app-shell.is-sidebar-collapsed .sidebar-link,
    .app-shell.is-sidebar-collapsed .sidebar-action { justify-content: center; padding-right: .35rem; padding-left: .35rem; }
    .app-shell.is-sidebar-collapsed .sidebar-link i,
    .app-shell.is-sidebar-collapsed .sidebar-action i { margin: 0; }
    .app-shell.is-sidebar-collapsed .sidebar-utilities { border-top: 1px solid var(--sidebar-line); }
    .app-shell.is-sidebar-collapsed.is-sidebar-hidden .app-sidebar { transform: translateX(-105%); }
    .app-shell.is-sidebar-collapsed.is-sidebar-hidden .app-main,
    .app-shell.is-sidebar-hidden .app-main { margin-left: 0; }
    .app-shell.is-sidebar-hidden .app-sidebar { transform: translateX(-105%); }
    .sidebar-restore { position: fixed; z-index: 1030; top: .8rem; left: .8rem; width: 40px; height: 40px; align-items: center; justify-content: center; border: 1px solid var(--sidebar-line); border-radius: 11px; background: var(--card-bg); box-shadow: 0 4px 14px rgba(59, 51, 49, .12); color: var(--text-dark); }
    .app-shell.is-sidebar-hidden .sidebar-restore { display: inline-flex; }
    @media (max-width: 991.98px) {
        .app-sidebar { width: 276px; transform: translateX(-105%); box-shadow: 1rem 0 3rem rgba(0,0,0,.14); }
        .app-shell.is-sidebar-collapsed .app-sidebar { width: 276px; padding-right: .85rem; padding-left: .85rem; }
        .app-shell.is-sidebar-collapsed .app-main { margin-left: 0; }
        .app-shell.is-sidebar-collapsed .sidebar-brand { justify-content: space-between; }
        .app-shell.is-sidebar-collapsed .sidebar-brand { flex-direction: row; gap: .4rem; padding-right: .25rem; padding-left: .25rem; }
        .app-shell.is-sidebar-collapsed .sidebar-brand-copy,
        .app-shell.is-sidebar-collapsed .sidebar-account .sidebar-user-copy,
        .app-shell.is-sidebar-collapsed .sidebar-account-chevron,
        .app-shell.is-sidebar-collapsed .sidebar-section-label,
        .app-shell.is-sidebar-collapsed .sidebar-link span,
        .app-shell.is-sidebar-collapsed .sidebar-action span { display: initial; }
        .app-shell.is-sidebar-collapsed .sidebar-tools { flex-direction: row; }
        .app-shell.is-sidebar-collapsed .sidebar-tool-theme,
        .app-shell.is-sidebar-collapsed .sidebar-tool-hide { display: inline-flex; }
        .app-shell.is-sidebar-collapsed .sidebar-tool-collapse { display: none; }
        .app-shell.is-sidebar-collapsed .sidebar-account { justify-content: flex-start; padding: .75rem .65rem; border-color: var(--sidebar-line); background: color-mix(in srgb, var(--card-bg) 93%, var(--primary-color)); }
        .app-shell.is-sidebar-collapsed .sidebar-link,
        .app-shell.is-sidebar-collapsed .sidebar-action { justify-content: flex-start; padding-right: .65rem; padding-left: .65rem; }
        .app-shell.is-sidebar-hidden .app-sidebar { transform: translateX(-105%); }
        .app-sidebar.is-open { transform: translateX(0); }
        .sidebar-mobile-close { display: inline-flex; width: 28px; height: 30px; align-items: center; justify-content: center; border: 0; border-radius: 8px; background: transparent; color: var(--sidebar-muted); }
        .sidebar-tool-hide { display: none; }
        .sidebar-restore { display: none !important; }
        .app-main { margin-left: 0; }
        .app-mobile-header { position: sticky; z-index: 1020; top: 0; display: flex; min-height: 58px; align-items: center; justify-content: space-between; gap: .7rem; padding: .55rem 1rem; border-bottom: 1px solid var(--border-color); background: color-mix(in srgb, var(--card-bg) 95%, transparent); color: var(--text-dark); }
        .app-mobile-header > span { flex: 1; }
        .app-sidebar-backdrop.is-visible { position: fixed; z-index: 1030; inset: 0; display: block; border: 0; background: rgba(24,20,19,.42); }
        body.sidebar-open { overflow: hidden; }
    }
</style>
