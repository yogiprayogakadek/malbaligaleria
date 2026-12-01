{{-- Sidebar Menu Component --}}
<div class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <h2>Mal Bali Galeria<span>Enjoy, Play, Eat, Shop</span></h2>
    </div>

    <button class="sidebar-close" id="sidebarClose" type="button" aria-label="Close menu">
        <span></span>
        <span></span>
        <span></span>
    </button>

    <nav aria-label="Main navigation">
        <ul>
            @foreach ($frontendMenus as $menu)
                <li><a href="{{ $menu->link }}">{{ $menu->name }}</a></li>
            @endforeach
        </ul>
    </nav>

    {{-- Mobile Search Bar --}}
    <div class="sidebar-search">
        <form class="search-bar" action="{{ route('frontend.directory.index') }}" method="GET">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"></circle>
                <path d="m21 21-4.35-4.35"></path>
            </svg>
            <label class="visually-hidden" for="sidebar-tenant-search">Search tenants</label>
            <input id="sidebar-tenant-search" name="search" type="search" placeholder="Search stores, brands...">
        </form>
    </div>
</div>
