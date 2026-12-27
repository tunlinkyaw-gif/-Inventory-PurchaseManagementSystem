<aside x-data="{ open: false }" class="fixed inset-y-0 left-0 z-40 w-[196px] border-r border-black/10 bg-white">
    <div class="flex h-[49px] items-center border-b border-black/10 px-4">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 text-sm font-semibold text-black">
            <span class="flex h-8 w-8 items-center items-center justify-center rounded-lg bg-black text-xs font-bold text-white">GS</span>
            <span>Golden Supply</span>
        </a>
    </div>

    <nav class="px-3 py-4">
        <a href="{{ route('dashboard') }}" class="ds-nav {{ request()->routeIs('dashboard') ? 'ds-nav-active' : '' }}">
            <span aria-hidden="true">▦</span><span>Dashboard</span>
        </a>
        <a href="{{ route('purchases.index') }}" class="ds-nav {{ request()->routeIs('purchases.*') ? 'ds-nav-active' : '' }}">
            <span aria-hidden="true">▤</span><span>Purchases</span>
        </a>
        <a href="{{ route('products.index') }}" class="ds-nav {{ request()->routeIs('products.*') ? 'ds-nav-active' : '' }}">
            <span aria-hidden="true">◇</span><span>Products</span>
        </a>
        <a href="{{ route('stock.create') }}" class="ds-nav {{ request()->routeIs('stock.*') ? 'ds-nav-active' : '' }}">
            <span aria-hidden="true">↔</span><span>Stock</span>
        </a>
        <a href="{{ route('reports.stock') }}" class="ds-nav {{ request()->routeIs('reports.*') ? 'ds-nav-active' : '' }}">
            <span aria-hidden="true">▥</span><span>Reports</span>
        </a>

        @can('manage-users')
            <div class="my-3 border-t border-black/10"></div>
            <a href="{{ route('categories.index') }}" class="ds-nav {{ request()->routeIs('categories.*') ? 'ds-nav-active' : '' }}">
                <span aria-hidden="true">○</span><span>Categories</span>
            </a>
            <a href="{{ route('suppliers.index') }}" class="ds-nav {{ request()->routeIs('suppliers.*') ? 'ds-nav-active' : '' }}">
                <span aria-hidden="true">○</span><span>Suppliers</span>
            </a>
            <a href="{{ route('staff.index') }}" class="ds-nav {{ request()->routeIs('staff.*') ? 'ds-nav-active' : '' }}">
                <span aria-hidden="true">○</span><span>Staff</span>
            </a>
        @endcan
    </nav>

    <div class="absolute bottom-0 left-0 right-0 border-t border-black/10 bg-white p-3">
        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 rounded-md px-1 py-2 text-xs text-black">
            <span class="flex h-8 w-8 items-center justify-center rounded-md bg-black text-xs font-bold text-white">
                {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
            </span>
            <span class="min-w-0">
                <span class="block truncate font-semibold">{{ Auth::user()->name }}</span>
                <span class="block truncate text-[10px] text-neutral-500">{{ Auth::user()->email }}</span>
            </span>
        </a>
        <form method="POST" action="{{ route('logout') }}" class="mt-1">
            @csrf
            <button class="w-full rounded-md px-2 py-1.5 text-left text-xs text-neutral-600 hover:bg-neutral-100">Log out</button>
        </form>
    </div>
</aside>

<header class="fixed left-[196px] right-0 top-0 z-30 flex h-[49px] items-center border-b border-black/10 bg-white px-5">
    <button type="button" class="text-xl leading-none" aria-label="Toggle navigation">☰</button>
</header>
