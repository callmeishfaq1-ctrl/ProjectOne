<header class="header-area">
    <!-- Topbar with Countdown -->
    <div class="bz-topbar-area" style="background-color: #212529; color: #fff; padding: 10px 0;">
        <div class="container text-center">
            <div class="d-flex flex-column flex-sm-row align-items-center justify-content-center gap-2">
                <span style="font-size: 14px; font-weight: 600; letter-spacing: 0.5px; color: #ffffff !important;">
                    End of Season Sale - Flat 50% OFF! Ends in: 
                </span>
                <div class="countdown-container">
                    <span id="days" class="countdown-box">07</span><span class="countdown-label">d</span>
                    <span class="countdown-separator">:</span>
                    <span id="hours" class="countdown-box">22</span><span class="countdown-label">h</span>
                    <span class="countdown-separator">:</span>
                    <span id="minutes" class="countdown-box">21</span><span class="countdown-label">m</span>
                    <span class="countdown-separator">:</span>
                    <span id="seconds" class="countdown-box">45</span><span class="countdown-label">s</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Middle Section -->
    <div class="bz-middle-area py-3 bg-white border-bottom">
        <div class="container">
            <!-- Mobile Layout -->
            <div class="d-flex d-lg-none align-items-center justify-content-between">
                <button id="mobileMenuToggle" class="border-0 bg-transparent p-0" style="width: 40px; height: 40px;">
                    <i class="fas fa-bars" style="font-size: 22px; color: #000;"></i>
                </button>
                
                <a href="{{ route('welcome') }}">
                    <svg viewBox="0 0 300 80" style="height: 38px; width: auto;">
                        <defs>
                            <linearGradient id="yellowG" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" stop-color="#FFD700" />
                                <stop offset="100%" stop-color="#FFA500" />
                            </linearGradient>
                            <linearGradient id="pinkG" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" stop-color="#FF69B4" />
                                <stop offset="100%" stop-color="#E30B5D" />
                            </linearGradient>
                        </defs>
                        <path d="M20,40 L40,20 L60,40 L60,70 L20,70 Z" fill="url(#yellowG)" />
                        <path d="M35,40 L45,40 L45,50 L35,50 Z" fill="url(#pinkG)" />
                        <text x="80" y="45" font-family="Arial, sans-serif" font-weight="700" font-size="26" fill="url(#yellowG)">Home</text>
                        <text x="80" y="70" font-family="Arial, sans-serif" font-weight="700" font-size="26" fill="url(#pinkG)">Spired</text>
                        <circle cx="25" cy="25" r="4" fill="url(#pinkG)" />
                        <circle cx="55" cy="25" r="4" fill="url(#pinkG)" />
                    </svg>
                </a>

                <div class="d-flex align-items-center gap-3">
                    <button id="mobileSearchBtn" class="border-0 bg-transparent p-0" style="width: 40px; height: 40px;">
                        <i class="fas fa-search" style="font-size: 20px; color: #000;"></i>
                    </button>
                    <!-- Mobile Account Icon with Dropdown -->
                    <div class="dropdown">
                        <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" style="color: #000; font-size: 20px; text-decoration: none;">
                            <i class="far fa-user"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            @guest
                                <li><a class="dropdown-item" href="{{ route('login') }}">Login</a></li>
                                <li><a class="dropdown-item" href="{{ route('register') }}">Register</a></li>
                            @else
                                <li><span class="dropdown-item-text fw-bold">Hi, {{ Auth::user()->name }}</span></li>
                                <li><a class="dropdown-item" href="{{ route('my.orders') }}">My Orders</a></li>
                                @if(Auth::user()->role === 'admin')
                                    <li><a class="dropdown-item" href="{{ url('/admin') }}">Dashboard</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="{{ route('logout') }}">Logout</a></li>
                            @endguest
                        </ul>
                    </div>
                    <a href="{{ route('cart') }}" class="position-relative">
                        <i class="fal fa-shopping-bag" style="font-size: 22px; color: #000;"></i> 
                        <span class="badge bg-dark position-absolute top-0 start-100 translate-middle rounded-pill" style="font-size: 10px;">
                            {{ session('cart') ? count(session('cart')) : 0 }}
                        </span>
                    </a>
                </div>
            </div>

            <!-- Mobile Search Input -->
            <div id="mobileSearchInput" class="search-bar-hidden mt-3 d-lg-none">
                <form action="{{ route('shop') }}" method="GET" class="d-flex">
                    <input type="text" name="search" class="form-control rounded-pill border-2" placeholder="What are you looking for?" style="border-color: #daa520 !important; font-size: 14px; padding: 10px 15px;">
                    <button class="btn btn-dark rounded-pill ms-2 px-4" type="submit" style="background: #000; white-space: nowrap;">Search</button>
                </form>
            </div>

            <!-- Desktop Layout -->
            <div class="d-none d-lg-flex align-items-center justify-content-between">
                <div class="header-logo">
                    <a href="{{ route('welcome') }}">
                        <svg viewBox="0 0 300 80" style="height: 45px; width: auto;">
                            <defs>
                                <linearGradient id="yellowG2" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="#FFD700" />
                                    <stop offset="100%" stop-color="#FFA500" />
                                </linearGradient>
                                <linearGradient id="pinkG2" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="#FF69B4" />
                                    <stop offset="100%" stop-color="#E30B5D" />
                                </linearGradient>
                            </defs>
                            <path d="M20,40 L40,20 L60,40 L60,70 L20,70 Z" fill="url(#yellowG2)" />
                            <path d="M35,40 L45,40 L45,50 L35,50 Z" fill="url(#pinkG2)" />
                            <text x="80" y="45" font-family="Arial, sans-serif" font-weight="700" font-size="28" fill="url(#yellowG2)">Home</text>
                            <text x="80" y="70" font-family="Arial, sans-serif" font-weight="700" font-size="28" fill="url(#pinkG2)">Spired</text>
                            <circle cx="25" cy="25" r="5" fill="url(#pinkG2)" />
                            <circle cx="55" cy="25" r="5" fill="url(#pinkG2)" />
                        </svg>
                    </a>
                </div>

                <!-- Desktop Search -->
                <form action="{{ route('shop') }}" method="GET" style="width: 40%; max-width: 400px;">
                    <div class="input-group">
                        <input type="search" name="search" placeholder="Search products..." 
                               value="{{ request('search') }}" 
                               class="form-control rounded-pill border-2" 
                               style="border-color: #daa520; font-size: 14px;">
                        <button type="submit" class="btn btn-dark rounded-pill ms-2 px-4" style="background: #000;">
                            <i class="far fa-search me-1"></i> Search
                        </button>
                    </div>
                </form>

                <!-- Desktop Icons -->
                <div class="d-flex align-items-center gap-4">
                    <a href="javascript:void(0);" id="theme-toggle" style="color: #000; font-size: 20px;">
                        <i class="fas fa-moon" id="theme-icon"></i>
                    </a>
                    <div class="dropdown">
                        <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown" style="color: #000; font-size: 20px; text-decoration: none;">
                            <i class="far fa-user"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            @guest
                                <li><a class="dropdown-item" href="{{ route('login') }}">Login</a></li>
                                <li><a class="dropdown-item" href="{{ route('register') }}">Register</a></li>
                            @else
                                <li><span class="dropdown-item-text fw-bold">Hi, {{ Auth::user()->name }}</span></li>
                                <li><a class="dropdown-item" href="{{ route('my.orders') }}">My Orders</a></li>
                                @if(Auth::user()->role === 'admin')
                                    <li><a class="dropdown-item" href="{{ url('/admin') }}">Dashboard</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="{{ route('logout') }}">Logout</a></li>
                            @endguest
                        </ul>
                    </div>
                    <a href="{{ route('wishlist') }}" class="position-relative" style="color: #000; font-size: 20px;">
                        <i class="far fa-heart"></i>
                        <span class="badge bg-dark position-absolute top-0 start-100 translate-middle rounded-pill" style="font-size: 10px;">
                            {{ session('wishlist') ? count(session('wishlist')) : 0 }}
                        </span>
                    </a>
                    <a href="{{ route('cart') }}" class="position-relative" style="color: #000; font-size: 20px;">
                        <i class="fal fa-shopping-bag"></i> 
                        <span class="badge bg-dark position-absolute top-0 start-100 translate-middle rounded-pill" style="font-size: 10px;">
                            {{ session('cart') ? count(session('cart')) : 0 }}
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Desktop Navigation -->
    <div class="bz-header-main d-none d-lg-block" id="sticky-header">
        <div class="container">
            <div class="bz-main-menu-wrap">
                <nav class="bz-main-menu">
                    <ul>
                        <li><a href="{{ route('shop') }}">NEW ARRIVALS</a></li>
                        <li><a href="{{ route('category.gardening') }}">GARDENING</a></li>
                        <li><a href="{{ route('category.household') }}">HOUSEHOLD</a></li>
                        <li><a href="{{ route('category.kids') }}">KIDS</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</header>

<!-- Mobile Sidebar -->
<div id="sidebarOverlay" class="sidebar-overlay"></div>
<div id="mobileSidebar" class="mobile-sidebar">
    <div class="sidebar-header d-flex justify-content-between align-items-center p-3" style="background: #daa520;">
        <h5 class="m-0 fw-bold" style="color: #000;">MENU</h5>
        <button id="closeSidebar" class="border-0 bg-transparent fw-bold" style="font-size: 28px; color: #000;">&times;</button>
    </div>
    <div class="sidebar-body p-3">
        <!-- User Info in Sidebar (Mobile) -->
        @auth
            <div class="sidebar-user-info mb-3 p-3" style="background: #f0f0f0; border-radius: 10px;">
                <div class="d-flex align-items-center gap-3">
                    <i class="fas fa-user-circle" style="font-size: 40px; color: #daa520;"></i>
                    <div>
                        <h6 class="mb-0 fw-bold">{{ Auth::user()->name }}</h6>
                        <small class="text-muted">{{ Auth::user()->email }}</small>
                    </div>
                </div>
            </div>
        @else
            <div class="sidebar-user-info mb-3 p-3" style="background: #f0f0f0; border-radius: 10px;">
                <div class="d-flex justify-content-between align-items-center">
                    <span>Welcome to HomeSpired!</span>
                    <a href="{{ route('login') }}" class="btn btn-sm" style="background: #daa520; color: #000;">Login</a>
                </div>
            </div>
        @endauth
        
        <ul class="list-unstyled">
            <li><a href="{{ route('shop') }}" class="sidebar-link">NEW ARRIVALS</a></li>
            <li><a href="{{ route('category.gardening') }}" class="sidebar-link">GARDENING</a></li>
            <li><a href="{{ route('category.household') }}" class="sidebar-link">HOUSEHOLD</a></li>
            <li><a href="{{ route('category.kids') }}" class="sidebar-link">KIDS</a></li>
            <li><a href="{{ route('contact') }}" class="sidebar-link">CONTACT</a></li>
            <li><a href="{{ route('blogs') }}" class="sidebar-link">BLOG</a></li>
            @auth
                <li><a href="{{ route('my.orders') }}" class="sidebar-link">MY ORDERS</a></li>
                <li><a href="{{ route('wishlist') }}" class="sidebar-link">WISHLIST</a></li>
                @if(Auth::user()->role === 'admin')
                    <li><a href="{{ url('/admin') }}" class="sidebar-link">ADMIN DASHBOARD</a></li>
                @endif
                <li><a href="{{ route('logout') }}" class="sidebar-link text-danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">LOGOUT</a></li>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            @endauth
        </ul>
    </div>
</div>

<style>
    /* Countdown Timer Styling */
    .countdown-container {
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    
    .countdown-box {
        background: #daa520;
        color: #000000 !important;
        padding: 4px 8px;
        border-radius: 4px;
        font-weight: 800;
        font-size: 16px;
        border: 1px solid #b8860b;
        min-width: 40px;
        text-align: center;
    }
    
    .countdown-label {
        color: #ffffff !important;
        font-size: 12px;
        font-weight: bold;
        margin-left: 2px;
    }
    
    .countdown-separator {
        color: #ffffff !important;
        font-weight: bold;
        padding: 0 4px;
        font-size: 14px;
    }
    
    /* Badge Styling */
    .badge {
        font-size: 10px;
        padding: 3px 6px;
        background: #000 !important;
        color: #fff !important;
    }
    
    /* Search Bar Animation */
    .search-bar-hidden {
        display: none;
        transition: all 0.3s ease;
    }
    
    .search-bar-visible {
        display: block !important;
        animation: slideDown 0.3s ease-out;
    }
    
    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    /* Mobile Sidebar Styles */
    .mobile-sidebar {
        position: fixed;
        top: 0;
        left: -300px;
        width: 280px;
        height: 100%;
        background: #fff;
        z-index: 10001;
        transition: 0.4s ease;
        box-shadow: 5px 0 15px rgba(0,0,0,0.1);
        overflow-y: auto;
    }
    
    .mobile-sidebar.active {
        left: 0;
    }
    
    .sidebar-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.6);
        z-index: 10000;
        display: none;
    }
    
    .sidebar-overlay.active {
        display: block;
    }
    
    .sidebar-link {
        display: block;
        padding: 12px 15px;
        margin-bottom: 8px;
        background: #f8f9fa;
        color: #000 !important;
        text-decoration: none;
        font-weight: 600;
        border-radius: 8px;
        font-size: 14px;
        border-left: 4px solid #daa520;
        transition: all 0.3s ease;
    }
    
    .sidebar-link:hover {
        background: #daa520;
        color: #000 !important;
        padding-left: 20px;
    }
    
    .sidebar-user-info {
        border-left: 4px solid #daa520;
    }
    
    /* Desktop Navigation */
    .bz-header-main {
        background-color: #daa520 !important;
        border-top: 2px solid #b8860b;
        border-bottom: 2px solid #b8860b;
    }
    
    .bz-main-menu ul {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
    }
    
    .bz-main-menu ul li {
        padding: 15px 25px;
    }
    
    .bz-main-menu ul li a {
        text-decoration: none;
        color: #000000 !important;
        font-weight: 700;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s ease;
    }
    
    .bz-main-menu ul li a:hover {
        color: #ffffff !important;
    }
    
    /* Sticky Header */
    .sticky {
        position: fixed;
        top: 0;
        width: 100%;
        z-index: 999;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        animation: slideDown 0.3s ease;
    }
    
    /* Dropdown Menu Styling */
    .dropdown-menu {
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        border: none;
        padding: 8px 0;
    }
    
    .dropdown-item {
        padding: 8px 20px;
        font-size: 14px;
        transition: all 0.3s ease;
    }
    
    .dropdown-item:hover {
        background-color: #daa520;
        color: #000;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .countdown-box {
            font-size: 13px;
            padding: 3px 6px;
            min-width: 34px;
        }
        
        .countdown-label {
            font-size: 10px;
        }
        
        .countdown-separator {
            font-size: 12px;
        }
        
        .dropdown-menu {
            min-width: 180px;
        }
    }
    
    @media (max-width: 480px) {
        .countdown-box {
            font-size: 11px;
            padding: 2px 5px;
            min-width: 28px;
        }
        
        .countdown-label {
            font-size: 9px;
        }
        
        .bz-topbar-area span {
            font-size: 11px;
        }
    }
</style>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Sidebar Controls
        const toggle = document.getElementById('mobileMenuToggle');
        const sidebar = document.getElementById('mobileSidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const close = document.getElementById('closeSidebar');

        if (toggle) {
            toggle.addEventListener('click', () => {
                sidebar.classList.add('active');
                overlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            });
        }

        const closeSidebar = () => {
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
            document.body.style.overflow = '';
        };

        if (close) close.addEventListener('click', closeSidebar);
        if (overlay) overlay.addEventListener('click', closeSidebar);

        // Close sidebar when clicking on a link
        document.querySelectorAll('.sidebar-link').forEach(link => {
            link.addEventListener('click', closeSidebar);
        });

        // Search Toggle
        const searchBtn = document.getElementById('mobileSearchBtn');
        const searchInput = document.getElementById('mobileSearchInput');

        if (searchBtn && searchInput) {
            searchBtn.addEventListener('click', () => {
                searchInput.classList.toggle('search-bar-visible');
            });
        }

        // Countdown Timer
        function updateCountdown() {
            const endDate = new Date();
            endDate.setDate(endDate.getDate() + 7);
            endDate.setHours(23, 59, 59, 0);
            
            const now = new Date().getTime();
            const distance = endDate - now;
            
            if (distance < 0) {
                const container = document.querySelector('.countdown-container');
                if (container) {
                    container.innerHTML = '<span class="sale-ended-badge" style="background:#dc3545; color:#fff; padding:4px 12px; border-radius:4px;">SALE ENDED</span>';
                }
                clearInterval(countdownInterval);
                return;
            }
            
            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);
            
            const daysEl = document.getElementById('days');
            const hoursEl = document.getElementById('hours');
            const minutesEl = document.getElementById('minutes');
            const secondsEl = document.getElementById('seconds');
            
            if (daysEl) daysEl.textContent = days.toString().padStart(2, '0');
            if (hoursEl) hoursEl.textContent = hours.toString().padStart(2, '0');
            if (minutesEl) minutesEl.textContent = minutes.toString().padStart(2, '0');
            if (secondsEl) secondsEl.textContent = seconds.toString().padStart(2, '0');
        }
        
        updateCountdown();
        const countdownInterval = setInterval(updateCountdown, 1000);
        
        // Dark Mode Toggle
        const themeToggle = document.getElementById('theme-toggle');
        const themeIcon = document.getElementById('theme-icon');
        const html = document.documentElement;
        
        const savedTheme = localStorage.getItem('theme') || 'light';
        html.setAttribute('data-theme', savedTheme);
        if (themeIcon) {
            if (savedTheme === 'dark') {
                themeIcon.classList.remove('fa-moon');
                themeIcon.classList.add('fa-sun');
            } else {
                themeIcon.classList.remove('fa-sun');
                themeIcon.classList.add('fa-moon');
            }
        }
        
        if (themeToggle) {
            themeToggle.addEventListener('click', (e) => {
                e.preventDefault();
                const currentTheme = html.getAttribute('data-theme');
                const newTheme = currentTheme === 'light' ? 'dark' : 'light';
                html.setAttribute('data-theme', newTheme);
                localStorage.setItem('theme', newTheme);
                
                if (themeIcon) {
                    if (newTheme === 'dark') {
                        themeIcon.classList.remove('fa-moon');
                        themeIcon.classList.add('fa-sun');
                    } else {
                        themeIcon.classList.remove('fa-sun');
                        themeIcon.classList.add('fa-moon');
                    }
                }
            });
        }
        
        // Sticky Header
        const header = document.getElementById("sticky-header");
        if (header) {
            window.addEventListener('scroll', function() {
                if (window.scrollY > 100) {
                    header.classList.add("sticky");
                } else {
                    header.classList.remove("sticky");
                }
            });
        }
    });
</script>