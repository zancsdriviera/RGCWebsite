@php
    // Fetch only main menus (excluding 'config' type)
    $mainMenus = \App\Models\MenuSetting::where('menu_type', 'main')->where('is_active', true)->orderBy('order')->get();

    $dropdownParents = \App\Models\MenuSetting::where('menu_type', 'dropdown_parent')
        ->where('is_active', true)
        ->orderBy('order')
        ->get();

    $headerSettings = \App\Models\MenuSetting::getHeaderSettings();
    $headerLogo =
        $headerSettings && $headerSettings->header_logo_path
            ? (\Illuminate\Support\Str::startsWith($headerSettings->header_logo_path, ['http://', 'https://'])
                ? $headerSettings->header_logo_path
                : asset('storage/' . $headerSettings->header_logo_path))
            : asset('images/RivieraHeaderLogo.png');

    // Define which URLs/routes should activate the COURSES button
    $coursesActiveUrls = ['courses', 'langer', 'couples'];
@endphp

<div class="M1_navbar">
    <!-- Top contact bar -->
    <div class="top-contact-bar d-flex justify-content-end align-items-center py-1 px-3">
        <div>
            @if ($headerSettings && $headerSettings->phone_number)
                <i class="bi bi-telephone-fill"></i>
                <a href="tel:{{ preg_replace('/[^0-9]/', '', $headerSettings->phone_number) }}" class="ms-1 phone-link">
                    {{ $headerSettings->phone_number }}
                </a>
            @endif

            @if ($headerSettings && $headerSettings->facebook_url)
                <a href="{{ $headerSettings->facebook_url }}" target="blank" class="text-white social-icon">
                    <i class="bi bi-facebook"></i>
                </a>
            @endif

            @if ($headerSettings && $headerSettings->instagram_url)
                <a href="{{ $headerSettings->instagram_url }}" target="blank" class="text-white social-icon">
                    <i class="bi bi-instagram"></i>
                </a>
            @endif

            @if ($headerSettings && $headerSettings->youtube_url)
                <a href="{{ $headerSettings->youtube_url }}" target="_blank" class="text-white social-icon">
                    <i class="bi bi-youtube"></i>
                </a>
            @endif
        </div>
    </div>

    <!-- Main navbar -->
    <nav class="navbar navbar-expand-lg navbar-light main-navbar px-3">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('home.frontend') }}">
            <img src="{{ $headerLogo }}" alt="Riviera Golf Club" height="80">
            <span class="brand-text ms-2">{{ $headerSettings->brand_text ?? 'RIVIERA GOLF CLUB' }}</span>
        </a>

        <!-- Mobile toggle button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">

            <span class="navbar-toggler-icon"></span>
            <span class="mobile-menu-label">MENU</span>

        </button>

        <!-- Menu links with proper spacing -->
        <div class="collapse navbar-collapse" id="mainNavbar">
            <!-- Mobile Sidebar Header -->
            <div class="mobile-sidebar-header d-lg-none">
                <a href="{{ route('home.frontend') }}" class="mobile-sidebar-logo">
                    <img src="{{ $headerLogo }}" alt="Riviera Golf Club">
                </a>

                <button class="mobile-sidebar-close" type="button" data-bs-toggle="collapse"
                    data-bs-target="#mainNavbar" aria-label="Close navigation">
                    &times;
                </button>
            </div>
            <ul class="navbar-nav ms-auto d-none d-lg-flex">
                @foreach ($mainMenus as $menu)
                    @php
                        $url = $menu->route_name ? route($menu->route_name) : $menu->url ?? '#';

                        // Special handling for COURSES button
                        if ($menu->menu_key == 'courses' || strtolower($menu->menu_label) == 'courses') {
                            // Check if current URL matches any of the courses-related pages
                            $currentPath = request()->path();
                            $isActive =
                                in_array($currentPath, $coursesActiveUrls) ||
                                in_array(explode('/', $currentPath)[0], $coursesActiveUrls);
                        } else {
                            // Default active state logic for other menus
                            $isActive =
                                request()->is(trim(parse_url($url, PHP_URL_PATH), '/')) ||
                                ($menu->route_name && request()->routeIs($menu->route_name));
                        }
                    @endphp
                    <li class="nav-item">
                        <a class="nav-link {{ $isActive ? 'active' : '' }}" href="{{ $url }}">
                            {{ $menu->menu_label }}
                        </a>
                    </li>
                @endforeach

                @foreach ($dropdownParents as $parent)
                    @php
                        $childrenByCategory = \App\Models\MenuSetting::where('parent_key', $parent->menu_key)
                            ->where('is_active', true)
                            ->orderBy('order')
                            ->get()
                            ->groupBy('category');

                        // Check if any child is active
                        $isParentActive = false;
                        foreach ($childrenByCategory as $category => $categoryChildren) {
                            foreach ($categoryChildren as $child) {
                                $childUrl = $child->route_name ? route($child->route_name) : $child->url ?? '#';
                                if (
                                    request()->is(trim(parse_url($childUrl, PHP_URL_PATH), '/')) ||
                                    ($child->route_name && request()->routeIs($child->route_name))
                                ) {
                                    $isParentActive = true;
                                    break 2;
                                }
                            }
                        }
                    @endphp

                    @if ($childrenByCategory->count() > 0)
                        <li class="nav-item dropdown position-relative">
                            <a class="nav-link {{ $isParentActive ? 'active' : '' }}" href="#"
                                id="{{ $parent->menu_key }}Dropdown">
                                {{ $parent->menu_label }}
                            </a>

                            <div class="dropdown-menu p-3 custom-dropdown"
                                aria-labelledby="{{ $parent->menu_key }}Dropdown">
                                <div class="d-flex">
                                    @foreach ($childrenByCategory as $category => $categoryChildren)
                                        @if ($category)
                                            <!-- Categories with headers -->
                                            <div class="me-4">
                                                <h6 class="dropdown-header facilities_header">{{ $category }}</h6>
                                                @foreach ($categoryChildren as $child)
                                                    @php
                                                        $childUrl = $child->route_name
                                                            ? route($child->route_name)
                                                            : $child->url ?? '#';
                                                        $isChildActive =
                                                            request()->is(
                                                                trim(parse_url($childUrl, PHP_URL_PATH), '/'),
                                                            ) ||
                                                            ($child->route_name &&
                                                                request()->routeIs($child->route_name));
                                                    @endphp
                                                    <a class="dropdown-item {{ $isChildActive ? 'active' : '' }}"
                                                        href="{{ $childUrl }}">
                                                        {{ $child->menu_label }}
                                                    </a>
                                                @endforeach
                                            </div>
                                        @endif
                                    @endforeach

                                    @foreach ($childrenByCategory as $category => $categoryChildren)
                                        @if (!$category)
                                            <!-- Uncategorized items - stack vertically -->
                                            <div class="me-4">
                                                @foreach ($categoryChildren as $child)
                                                    @php
                                                        $childUrl = $child->route_name
                                                            ? route($child->route_name)
                                                            : $child->url ?? '#';
                                                        $isChildActive =
                                                            request()->is(
                                                                trim(parse_url($childUrl, PHP_URL_PATH), '/'),
                                                            ) ||
                                                            ($child->route_name &&
                                                                request()->routeIs($child->route_name));
                                                    @endphp
                                                    <a class="dropdown-item {{ $isChildActive ? 'active' : '' }}"
                                                        href="{{ $childUrl }}">
                                                        {{ $child->menu_label }}
                                                    </a>
                                                @endforeach
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </li>
                    @endif
                @endforeach

                @php
                    $liveHeader = \App\Models\LiveScoreHeader::where('status', 1)->first();
                @endphp

                @if ($liveHeader)
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('live-scores') ? 'active' : '' }}"
                            href="{{ route('live-scores') }}">
                            LIVE SCORING
                        </a>
                    </li>
                @endif
            </ul>
            <!-- Mobile Sidebar Navigation -->
            <ul class="mobile-sidebar-nav d-lg-none" id="mobileSidebarNav">

                {{-- Main menu links --}}
                @foreach ($mainMenus as $menu)
                    @php
                        $url = $menu->route_name ? route($menu->route_name) : $menu->url ?? '#';

                        if ($menu->menu_key == 'courses' || strtolower($menu->menu_label) == 'courses') {
                            $currentPath = request()->path();
                            $isActive =
                                in_array($currentPath, $coursesActiveUrls) ||
                                in_array(explode('/', $currentPath)[0], $coursesActiveUrls);
                        } else {
                            $isActive =
                                request()->is(trim(parse_url($url, PHP_URL_PATH), '/')) ||
                                ($menu->route_name && request()->routeIs($menu->route_name));
                        }
                    @endphp

                    <li>
                        <a href="{{ $url }}" class="mobile-menu-link {{ $isActive ? 'active' : '' }}">
                            {{ $menu->menu_label }}
                        </a>
                    </li>
                @endforeach

                {{-- Expandable dropdown menus --}}
                @foreach ($dropdownParents as $parent)
                    @php
                        $childrenByCategory = \App\Models\MenuSetting::where('parent_key', $parent->menu_key)
                            ->where('is_active', true)
                            ->orderBy('order')
                            ->get()
                            ->groupBy('category');

                        $isParentActive = false;

                        foreach ($childrenByCategory as $category => $categoryChildren) {
                            foreach ($categoryChildren as $child) {
                                $childUrl = $child->route_name ? route($child->route_name) : $child->url ?? '#';

                                if (
                                    request()->is(trim(parse_url($childUrl, PHP_URL_PATH), '/')) ||
                                    ($child->route_name && request()->routeIs($child->route_name))
                                ) {
                                    $isParentActive = true;
                                    break 2;
                                }
                            }
                        }
                    @endphp

                    @if ($childrenByCategory->count() > 0)
                        <li class="mobile-menu-section">

                            <button type="button" class="mobile-menu-parent {{ $isParentActive ? 'active' : '' }}"
                                data-bs-toggle="collapse" data-bs-target="#mobileSubmenu{{ $parent->id }}"
                                aria-expanded="{{ $isParentActive ? 'true' : 'false' }}">

                                <span>{{ $parent->menu_label }}</span>
                                <i class="bi bi-chevron-down"></i>
                            </button>

                            <div class="collapse mobile-submenu {{ $isParentActive ? 'show' : '' }}"
                                id="mobileSubmenu{{ $parent->id }}" data-bs-parent="#mobileSidebarNav">

                                @foreach ($childrenByCategory as $category => $categoryChildren)
                                    @if ($category)
                                        <div class="mobile-submenu-heading">
                                            {{ $category }}
                                        </div>
                                    @endif

                                    @foreach ($categoryChildren as $child)
                                        @php
                                            $childUrl = $child->route_name
                                                ? route($child->route_name)
                                                : $child->url ?? '#';

                                            $isChildActive =
                                                request()->is(trim(parse_url($childUrl, PHP_URL_PATH), '/')) ||
                                                ($child->route_name && request()->routeIs($child->route_name));
                                        @endphp

                                        <a href="{{ $childUrl }}"
                                            class="mobile-submenu-link {{ $isChildActive ? 'active' : '' }}">
                                            {{ $child->menu_label }}
                                        </a>
                                    @endforeach
                                @endforeach
                            </div>
                        </li>
                    @endif
                @endforeach

                {{-- Live Scoring --}}
                @if ($liveHeader)
                    <li>
                        <a href="{{ route('live-scores') }}"
                            class="mobile-menu-link {{ request()->routeIs('live-scores') ? 'active' : '' }}">
                            LIVE SCORING
                        </a>
                    </li>
                @endif
            </ul>
            <!-- Mobile Sidebar Language Selector -->
            <div class="mobile-sidebar-language d-lg-none">
                <label>Language</label>

                <div class="dropdown lang-picker">
                    <button class="btn btn-light dropdown-toggle lang-picker-toggle" type="button"
                        data-bs-toggle="dropdown" aria-expanded="false">

                        <img class="lang-flag" src="https://flagcdn.com/gb.svg" alt="" width="28"
                            height="20" loading="eager" decoding="async">
                        <span class="lang-picker-label">English</span>
                    </button>

                    <div class="dropdown-menu">
                        <button type="button" class="dropdown-item lang-picker-option" data-lang="en"
                            data-label="English">
                            <img class="lang-flag" src="https://flagcdn.com/gb.svg" alt="" width="28"
                                height="20" loading="eager" decoding="async">
                            English
                        </button>

                        <button type="button" class="dropdown-item lang-picker-option" data-lang="ja"
                            data-label="日本語">
                            <img class="lang-flag" src="https://flagcdn.com/jp.svg" alt="" width="28"
                                height="20" loading="eager" decoding="async">
                            日本語
                        </button>

                        <button type="button" class="dropdown-item lang-picker-option" data-lang="ko"
                            data-label="한국어">
                            <img class="lang-flag" src="https://flagcdn.com/kr.svg" alt="" width="28"
                                height="20" loading="eager" decoding="async">
                            한국어
                        </button>
                    </div>
                </div>

                <!-- Hidden select used by Google Translate -->
                <select id="mobile-lang-select" class="lang-select d-none">
                    <option value="en">English</option>
                    <option value="ja">日本語</option>
                    <option value="ko">한국어</option>
                </select>
            </div>
        </div>
        <!-- Mobile Sidebar Background Overlay -->
        <button class="mobile-sidebar-overlay" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
            aria-label="Close navigation menu">
        </button>
    </nav>
</div>
