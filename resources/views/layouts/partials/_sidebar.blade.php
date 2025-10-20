<div class="sidebar-area" id="sidebar-area">
    <div class="logo position-relative d-flex align-items-center justify-content-between">
        <a href="{{ route('dashboard.ecommerce') }}" class="d-block text-decoration-none position-relative">
            <img src="{{ asset('assets/images/logo-icon.png') }}" alt="logo-icon">
            <span class="logo-text text-secondary fw-semibold">Iqbal</span>
        </a> 
        <button class="sidebar-burger-menu-close bg-transparent py-3 border-0 opacity-0 z-n1 position-absolute top-50 end-0 translate-middle-y" id="sidebar-burger-menu-close">
            <span class="border-1 d-block for-dark-burger" style="border-bottom: 1px solid #475569; height: 1px; width: 25px; transform: rotate(45deg);"></span>
            <span class="border-1 d-block for-dark-burger" style="border-bottom: 1px solid #475569; height: 1px; width: 25px; transform: rotate(-45deg);"></span>
        </button>
        <button class="sidebar-burger-menu bg-transparent p-0 border-0" id="sidebar-burger-menu">
            <span class="border-1 d-block for-dark-burger" style="border-bottom: 1px solid #475569; height: 1px; width: 25px;"></span>
            <span class="border-1 d-block for-dark-burger" style="border-bottom: 1px solid #475569; height: 1px; width: 25px; margin: 6px 0;"></span>
            <span class="border-1 d-block for-dark-burger" style="border-bottom: 1px solid #475569; height: 1px; width: 25px;"></span>
        </button>
    </div>

    <aside id="layout-menu" class="layout-menu menu-vertical menu active" data-simplebar>
        <ul class="menu-inner">
            {{-- Loop untuk setiap item menu dari MenuService --}}
            @foreach ($menuItems as $menu)
                {{-- Cek jika ini adalah menu tunggal (tanpa anak) --}}
                @if ($menu->children->isEmpty())
                    <li class="menu-item {{ request()->is(substr($menu->url, 1) . '*') ? 'active' : '' }}">
                        <a href="{{ url($menu->url) }}" class="menu-link">
                            <span class="material-symbols-outlined menu-icon">{{ $menu->icon }}</span>
                            <span class="title">{{ $menu->name }}</span>
                        </a>
                    </li>
                @else
                    {{-- Render sebagai menu dengan sub-menu (dropdown) --}}
                    @php
                        // Cek apakah ada anak menu yang aktif, untuk membuka dropdown induknya
                        $isParentActive = false;
                        foreach ($menu->children->filter(fn($child) => auth()->user()->can($child->permission_name)) as $child) {
                            if (request()->is(substr($child->url, 1) . '*')) {
                                $isParentActive = true;
                                break;
                            }
                        }
                    @endphp
                    <li class="menu-item {{ $isParentActive ? 'open' : '' }}">
                        <a href="javascript:void(0);" class="menu-link menu-toggle">
                            <span class="material-symbols-outlined menu-icon">{{ $menu->icon }}</span>
                            <span class="title">{{ $menu->name }}</span>
                        </a>
                        <ul class="menu-sub">
                            {{-- Loop untuk setiap sub-menu (anak) --}}
                            @foreach ($menu->children as $child)
                                {{-- Hanya tampilkan anak menu jika user punya permission --}}
                                @can($child->permission_name)
                                <li class="menu-item {{ request()->is(substr($child->url, 1) . '*') ? 'active' : '' }}">
                                    <a href="{{ url($child->url) }}" class="menu-link">
                                        {{ $child->name }}
                                    </a>
                                </li>
                                @endcan
                            @endforeach
                        </ul>
                    </li>
                @endif
            @endforeach
        </ul>
    </aside>
</div>