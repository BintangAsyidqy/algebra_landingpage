<!-- Navbar Component -->
<header id="navbar" class="glass-navbar">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center h-16">
            <a href="{{ route('welcome') }}" class="navbar-brand">
                <img src="{{ asset('assets/logo.png') }}" alt="Algebra IIBS Logo" class="h-10 w-auto">
            </a>

            <!-- Desktop nav -->
            <nav class="hidden md:flex items-center gap-6 max-w-full overflow-hidden">
                <a href="{{ route('welcome') }}" class="text-white hover:text-blue-200 font-medium text-xs transition-colors duration-200">
                    Home
                </a>
                <a href="#tentang" class="text-white hover:text-blue-200 font-medium text-xs transition-colors duration-200">
                    Tentang Kami
                </a>
                <a href="#program" class="text-white hover:text-blue-200 font-medium text-xs transition-colors duration-200">
                    Program Unggulan
                </a>
                
                <!-- Registration Link -->
                @if(request()->routeIs('registration.*', 'admin.*'))
                    <a href="{{ route('welcome') }}" class="bg-white hover:bg-blue-50 text-blue-800 font-bold px-4 py-1 rounded-full text-xs transition-all duration-300 hover:-translate-y-0.5 hover:shadow-lg shadow-white/20">
                        <i class="fas fa-home text-xs"></i> Beranda
                    </a>
                @else
                    <a href="{{ route('registration.simple.step1') }}" class="bg-white hover:bg-blue-50 text-blue-800 font-bold px-4 py-1 rounded-full text-xs transition-all duration-300 hover:-translate-y-0.5 hover:shadow-lg shadow-white/20">
                        Daftar Sekarang
                    </a>
                @endif
            
                @auth
                    <a href="{{ route('admin.registrations.index') }}" class="ml-2 bg-white/20 hover:bg-white/30 text-white font-bold px-5 py-2 rounded-full text-sm transition-all duration-300 hover:-translate-y-0.5 hover:shadow-lg backdrop-blur-sm">
                        <i class="fas fa-tachometer-alt"></i> Panel
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="inline ml-2">
                        @csrf
                        <button type="submit" class="bg-red-500/80 hover:bg-red-600 text-white font-bold px-5 py-2 rounded-full text-sm transition-all duration-300 hover:-translate-y-0.5 hover:shadow-lg backdrop-blur-sm">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                @endauth
            </nav>

            <!-- Mobile menu button -->
            <button id="mobile-menu-btn" class="md:hidden text-white p-2 flex items-center justify-center" onclick="toggleMobileMenu()">
                <!-- Hamburger icon (default) -->
                <svg id="hamburger-icon" class="w-6 h-6 block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
                <!-- Close icon (when menu is open) -->
                <svg id="close-icon" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Mobile nav -->
        <nav id="mobile-nav" class="hidden md:hidden absolute top-full left-0 right-0 bg-gradient-to-b from-blue-900/95 to-blue-800/95 backdrop-blur-lg border-t border-blue-700/50 shadow-2xl">
            <div class="container mx-auto px-4 py-6 space-y-2">
                <!-- Main Navigation -->
                <div class="space-y-2">
                    <a href="{{ route('welcome') }}" class="flex items-center gap-3 py-3 px-4 text-white hover:bg-white/10 rounded-xl transition-all duration-200 group">
                        <i class="fas fa-home text-blue-300 group-hover:text-white transition-colors w-5 text-center"></i>
                        <span class="font-medium">Home</span>
                    </a>
                    <a href="#tentang" class="flex items-center gap-3 py-3 px-4 text-white hover:bg-white/10 rounded-xl transition-all duration-200 group">
                        <i class="fas fa-info-circle text-blue-300 group-hover:text-white transition-colors w-5 text-center"></i>
                        <span class="font-medium">Tentang Kami</span>
                    </a>
                    <a href="#program" class="flex items-center gap-3 py-3 px-4 text-white hover:bg-white/10 rounded-xl transition-all duration-200 group">
                        <i class="fas fa-star text-blue-300 group-hover:text-white transition-colors w-5 text-center"></i>
                        <span class="font-medium">Program Unggulan</span>
                    </a>
                </div>
                
                <!-- Registration CTA -->
                <div class="border-t border-blue-700/30 pt-4 mt-4">
                    @if(request()->routeIs('registration.*', 'admin.*'))
                        <a href="{{ route('welcome') }}" class="flex items-center justify-center gap-2 w-full py-3 px-4 bg-white text-blue-800 font-bold rounded-xl transition-all duration-300 hover:bg-blue-50 hover:shadow-lg transform hover:-translate-y-0.5">
                            <i class="fas fa-home"></i>
                            <span>Beranda</span>
                        </a>
                    @else
                        <a href="{{ route('registration.simple.step1') }}" class="flex items-center justify-center gap-2 w-full py-3 px-4 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-bold rounded-xl transition-all duration-300 hover:shadow-lg transform hover:-translate-y-0.5">
                            <i class="fas fa-edit"></i>
                            <span>Daftar Sekarang</span>
                        </a>
                    @endif
                </div>
                
                <!-- Auth Section -->
                <div class="border-t border-blue-700/30 pt-4 mt-4">
                    @guest
                        <a href="{{ route('login') }}" class="flex items-center justify-center gap-2 w-full py-3 px-4 bg-white/20 hover:bg-white/30 text-white font-bold rounded-xl transition-all duration-300 backdrop-blur-sm">
                            <i class="fas fa-sign-in-alt"></i>
                            <span>Admin Login</span>
                        </a>
                    @else
                        <a href="{{ route('admin.registrations.index') }}" class="flex items-center justify-center gap-2 w-full py-3 px-4 bg-white/20 hover:bg-white/30 text-white font-bold rounded-xl transition-all duration-300 backdrop-blur-sm">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Admin Panel</span>
                        </a>
                        <form action="{{ route('logout') }}" method="POST" class="mt-2">
                            @csrf
                            <button type="submit" class="flex items-center justify-center gap-2 w-full py-3 px-4 bg-red-500/80 hover:bg-red-600 text-white font-bold rounded-xl transition-all duration-300 backdrop-blur-sm">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                    @endguest
                </div>
            </div>
        </nav>
    </div>
</header>

<script>
function toggleMobileMenu() {
    const mobileNav = document.getElementById('mobile-nav');
    const menuBtn = document.getElementById('mobile-menu-btn');
    const hamburgerIcon = document.getElementById('hamburger-icon');
    const closeIcon = document.getElementById('close-icon');
    const body = document.body;
    
    mobileNav.classList.toggle('hidden');
    
    // Toggle icons
    if (!mobileNav.classList.contains('hidden')) {
        // Show close icon, hide hamburger
        hamburgerIcon.classList.add('hidden');
        closeIcon.classList.remove('hidden');
        menuBtn.classList.add('active');
        body.style.overflow = 'hidden';
        mobileNav.classList.add('animate-slide-down');
    } else {
        // Show hamburger, hide close
        hamburgerIcon.classList.remove('hidden');
        closeIcon.classList.add('hidden');
        menuBtn.classList.remove('active');
        body.style.overflow = '';
        mobileNav.classList.remove('animate-slide-down');
    }
}

// Close mobile menu when clicking outside
document.addEventListener('click', function(event) {
    const mobileNav = document.getElementById('mobile-nav');
    const menuBtn = document.getElementById('mobile-menu-btn');
    const hamburgerIcon = document.getElementById('hamburger-icon');
    const closeIcon = document.getElementById('close-icon');
    
    if (!mobileNav.contains(event.target) && !menuBtn.contains(event.target)) {
        mobileNav.classList.add('hidden');
        hamburgerIcon.classList.remove('hidden');
        closeIcon.classList.add('hidden');
        menuBtn.classList.remove('active');
        document.body.style.overflow = '';
        mobileNav.classList.remove('animate-slide-down');
    }
});

// Close mobile menu on escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        const mobileNav = document.getElementById('mobile-nav');
        const menuBtn = document.getElementById('mobile-menu-btn');
        const hamburgerIcon = document.getElementById('hamburger-icon');
        const closeIcon = document.getElementById('close-icon');
        
        if (!mobileNav.classList.contains('hidden')) {
            mobileNav.classList.add('hidden');
            hamburgerIcon.classList.remove('hidden');
            closeIcon.classList.add('hidden');
            menuBtn.classList.remove('active');
            document.body.style.overflow = '';
            mobileNav.classList.remove('animate-slide-down');
        }
    }
});

// Close mobile menu on anchor click (for smooth scroll)
document.querySelectorAll('#mobile-nav a[href^="#"]').forEach(function(link) {
    link.addEventListener('click', function() {
        const mobileNav = document.getElementById('mobile-nav');
        const menuBtn = document.getElementById('mobile-menu-btn');
        const hamburgerIcon = document.getElementById('hamburger-icon');
        const closeIcon = document.getElementById('close-icon');
        
        mobileNav.classList.add('hidden');
        hamburgerIcon.classList.remove('hidden');
        closeIcon.classList.add('hidden');
        menuBtn.classList.remove('active');
        document.body.style.overflow = '';
        mobileNav.classList.remove('animate-slide-down');
    });
});

// Navbar scroll effect
window.addEventListener('scroll', function() {
    const navbar = document.getElementById('navbar');
    if (window.scrollY > 60) {
        navbar.style.boxShadow = '0 4px 30px rgba(30,58,138,0.3)';
    } else {
        navbar.style.boxShadow = 'none';
    }
});
</script>

<style>
/* Mobile menu animations */
@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-slide-down {
    animation: slideDown 0.3s ease-out;
}

/* Mobile menu button active state */
#mobile-menu-btn.active {
    background-color: rgba(255, 255, 255, 0.1);
    border-radius: 8px;
    transition: all 0.3s ease;
}

/* Better touch targets for mobile */
#mobile-nav a {
    min-height: 48px; /* iOS touch target size */
    touch-action: manipulation; /* Prevent double-tap zoom */
}

/* Fix navbar overflow */
#navbar {
    max-width: 100vw;
    overflow-x: hidden;
}

/* Mobile nav fixes */
@media (max-width: 768px) {
    #navbar {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 50;
    }
    
    #mobile-nav {
        position: fixed;
        top: 64px;
        left: 0;
        right: 0;
        z-index: 40;
        max-height: calc(100vh - 64px);
        overflow-y: auto;
    }
}
</style>
