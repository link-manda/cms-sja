<!-- Floating Island Navigation (Architectural Edition) -->
@php($homeUrl = localized_home_url())
<header class="fixed top-4 inset-x-0 z-50 transition-all duration-500 ease-haptic" id="navbar">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="glass-pill rounded-full px-5 sm:px-6 py-3 flex justify-between items-center transition-all duration-300">
            <!-- Brand Identity -->
            <a href="{{ $homeUrl }}" class="flex items-center gap-3 group focus:outline-none focus-visible:ring-2 focus-visible:ring-secondary rounded-xl">
                <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center p-1.5 shadow-sm border border-black/5 group-hover:shadow-md group-hover:scale-105 transition-all duration-300">
                    <img src="{{ asset('assets/logo-256.png') }}" alt="PT Sistem Jaya Abadi Logo" class="w-full h-full object-contain"
                        onerror="this.src='https://ui-avatars.com/api/?name=SJA&background=11161B&color=FAF9F6'">
                </div>
                <div class="flex flex-col">
                    <span class="font-display font-bold text-primary tracking-tight text-base sm:text-lg whitespace-nowrap group-hover:text-secondary transition-colors duration-200">
                        Sistem Jaya Abadi
                    </span>
                    <span class="text-[9px] uppercase tracking-[0.2em] font-medium text-muted -mt-1 hidden sm:block">
                        {{ __('public.nav.general_contractor') }}
                    </span>
                </div>
            </a>

            <!-- Desktop Navigation Links -->
            <nav class="hidden xl:flex items-center space-x-1 sm:space-x-2">
                <a href="{{ $homeUrl }}#home"
                    class="px-3.5 py-1.5 rounded-full text-xs font-semibold uppercase tracking-wider text-muted hover:text-primary hover:bg-black/5 transition-all duration-200">
                    {{ __('public.nav.home') }}
                </a>
                <a href="{{ $homeUrl }}#about"
                    class="px-3.5 py-1.5 rounded-full text-xs font-semibold uppercase tracking-wider text-muted hover:text-primary hover:bg-black/5 transition-all duration-200">
                    {{ __('public.nav.about') }}
                </a>
                <a href="{{ $homeUrl }}#services"
                    class="px-3.5 py-1.5 rounded-full text-xs font-semibold uppercase tracking-wider text-muted hover:text-primary hover:bg-black/5 transition-all duration-200">
                    {{ __('public.nav.services') }}
                </a>
                <a href="{{ localized_route('public.projects.index') }}"
                    class="px-3.5 py-1.5 rounded-full text-xs font-semibold uppercase tracking-wider transition-all duration-200 {{ request()->routeIs('public.projects.*', 'id.public.projects.*') ? 'bg-primary text-white shadow-sm' : 'text-muted hover:text-primary hover:bg-black/5' }}">
                    {{ __('public.nav.projects') }}
                </a>
                <a href="{{ localized_route('public.calculator.index') }}"
                    class="px-3.5 py-1.5 rounded-full text-xs font-semibold uppercase tracking-wider transition-all duration-200 {{ request()->routeIs('public.calculator.*', 'id.public.calculator.*') ? 'bg-primary text-white shadow-sm' : 'text-muted hover:text-primary hover:bg-black/5' }}">
                    {{ __('public.nav.calculator') }}
                </a>

                @if (request()->routeIs('home', 'id.home', 'public.*', 'id.public.*'))
                    <div class="ml-2 flex items-center rounded-full border border-black/10 bg-white/70 p-1 text-[10px] font-bold uppercase tracking-wider" aria-label="{{ __('public.nav.language') }}">
                        <a href="{{ locale_route('en') }}" hreflang="en" @if (app()->getLocale() === 'en') aria-current="page" @endif
                            class="rounded-full px-2.5 py-1 transition {{ app()->getLocale() === 'en' ? 'bg-primary text-white' : 'text-muted hover:text-primary' }}">EN</a>
                        <a href="{{ locale_route('id') }}" hreflang="id" @if (app()->getLocale() === 'id') aria-current="page" @endif
                            class="rounded-full px-2.5 py-1 transition {{ app()->getLocale() === 'id' ? 'bg-primary text-white' : 'text-muted hover:text-primary' }}">ID</a>
                    </div>
                @endif
            </nav>

            <!-- Right Actions: Auth & Button-in-Button CTA -->
            <div class="hidden sm:flex items-center gap-3">
                @auth
                    <a href="{{ url('/dashboard') }}"
                        class="text-xs font-semibold uppercase tracking-wider text-primary hover:text-secondary px-3 py-2 rounded-full hover:bg-black/5 transition flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-base">dashboard</span>
                        <span>{{ __('public.nav.dashboard') }}</span>
                    </a>
                @endauth

                <!-- Nested Island CTA with Kinetic Motion -->
                <a href="https://wa.me/{{ format_wa_number(setting('contact_whatsapp', '628123456789')) }}?text={{ urlencode(__('public.wa.consult')) }}"
                    target="_blank" rel="noopener noreferrer"
                    class="rounded-full bg-secondary hover:bg-secondary-hover text-white pl-4 sm:pl-5 pr-2 py-2 flex items-center gap-2.5 font-semibold text-xs uppercase tracking-wider whitespace-nowrap shadow-sm hover:shadow-glow active:scale-[0.98] transition-all duration-300 group">
                    <span>{{ __('public.nav.consult') }}</span>
                    <span class="w-6 h-6 rounded-full bg-white/20 flex items-center justify-center group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:scale-110 transition-transform duration-300">
                        <span class="material-symbols-outlined text-sm font-bold">north_east</span>
                    </span>
                </a>
            </div>

            <!-- Mobile Hamburger Morph Trigger -->
            <button class="xl:hidden p-2 text-primary focus:outline-none rounded-full hover:bg-black/5 transition"
                id="mobile-menu-btn"
                aria-label="{{ __('public.nav.toggle_menu') }}"
                onclick="toggleMobileMenu()">
                <div class="w-6 h-5 flex flex-col justify-between items-center relative" id="hamburger-icon">
                    <span class="w-full h-0.5 bg-primary rounded-full transition-all duration-300 ease-haptic origin-left" id="line-1"></span>
                    <span class="w-full h-0.5 bg-primary rounded-full transition-all duration-200" id="line-2"></span>
                    <span class="w-full h-0.5 bg-primary rounded-full transition-all duration-300 ease-haptic origin-left" id="line-3"></span>
                </div>
            </button>
        </div>

        <!-- Mobile Full-Screen Glass Menu Modal -->
        <div id="mobile-menu"
            class="hidden xl:hidden glass-card mt-3 rounded-3xl p-6 flex flex-col space-y-4 shadow-ambient transition-all duration-500 ease-haptic border border-white/80">
            <div class="flex flex-col space-y-2">
                <a href="{{ $homeUrl }}#home" onclick="toggleMobileMenu()"
                    class="text-sm font-semibold uppercase tracking-wider text-muted hover:text-primary p-2.5 rounded-xl hover:bg-black/5 transition">
                    {{ __('public.nav.home') }}
                </a>
                <a href="{{ $homeUrl }}#about" onclick="toggleMobileMenu()"
                    class="text-sm font-semibold uppercase tracking-wider text-muted hover:text-primary p-2.5 rounded-xl hover:bg-black/5 transition">
                    {{ __('public.nav.about') }}
                </a>
                <a href="{{ $homeUrl }}#services" onclick="toggleMobileMenu()"
                    class="text-sm font-semibold uppercase tracking-wider text-muted hover:text-primary p-2.5 rounded-xl hover:bg-black/5 transition">
                    {{ __('public.nav.services') }}
                </a>
                <a href="{{ localized_route('public.projects.index') }}" onclick="toggleMobileMenu()"
                    class="text-sm font-semibold uppercase tracking-wider p-2.5 rounded-xl transition {{ request()->routeIs('public.projects.*', 'id.public.projects.*') ? 'bg-primary text-white font-bold' : 'text-muted hover:text-primary hover:bg-black/5' }}">
                    {{ __('public.nav.projects_portfolio') }}
                </a>
                <a href="{{ localized_route('public.calculator.index') }}" onclick="toggleMobileMenu()"
                    class="text-sm font-semibold uppercase tracking-wider p-2.5 rounded-xl transition {{ request()->routeIs('public.calculator.*', 'id.public.calculator.*') ? 'bg-primary text-white font-bold' : 'text-muted hover:text-primary hover:bg-black/5' }}">
                    {{ __('public.nav.calculator') }}
                </a>
                @if (request()->routeIs('home', 'id.home', 'public.*', 'id.public.*'))
                    <div class="flex items-center justify-between border-t border-black/5 pt-3 mt-1">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-muted">{{ __('public.nav.language') }}</span>
                        <div class="flex items-center rounded-full border border-black/10 bg-white/70 p-1 text-[10px] font-bold uppercase tracking-wider">
                            <a href="{{ locale_route('en') }}" hreflang="en" @if (app()->getLocale() === 'en') aria-current="page" @endif
                                class="rounded-full px-2.5 py-1 transition {{ app()->getLocale() === 'en' ? 'bg-primary text-white' : 'text-muted hover:text-primary' }}">EN</a>
                            <a href="{{ locale_route('id') }}" hreflang="id" @if (app()->getLocale() === 'id') aria-current="page" @endif
                                class="rounded-full px-2.5 py-1 transition {{ app()->getLocale() === 'id' ? 'bg-primary text-white' : 'text-muted hover:text-primary' }}">ID</a>
                        </div>
                    </div>
                @endif
                @auth
                    <a href="{{ url('/dashboard') }}"
                        class="text-sm font-semibold uppercase tracking-wider text-primary p-2.5 rounded-xl hover:bg-black/5 transition flex items-center gap-2">
                        <span class="material-symbols-outlined text-lg">dashboard</span>
                        <span>{{ __('public.nav.admin_dashboard') }}</span>
                    </a>
                @endauth
            </div>

            <div class="pt-2 border-t border-black/5">
                <a href="https://wa.me/{{ format_wa_number(setting('contact_whatsapp', '628123456789')) }}?text={{ urlencode(__('public.wa.consult')) }}"
                    target="_blank" rel="noopener noreferrer"
                    class="w-full rounded-2xl bg-secondary hover:bg-secondary-hover text-white py-3.5 px-5 flex items-center justify-center gap-2 font-bold text-xs uppercase tracking-wider shadow-sm transition-all duration-200">
                    <span>{{ __('public.nav.consult') }}</span>
                    <span class="material-symbols-outlined text-sm">north_east</span>
                </a>
            </div>
        </div>
    </div>
</header>

<script>
    function toggleMobileMenu() {
        const menu = document.getElementById('mobile-menu');
        const line1 = document.getElementById('line-1');
        const line2 = document.getElementById('line-2');
        const line3 = document.getElementById('line-3');

        if (menu.classList.contains('hidden')) {
            menu.classList.remove('hidden');
            line1.classList.add('rotate-45', 'translate-x-0.5', '-translate-y-0.5');
            line2.classList.add('opacity-0');
            line3.classList.add('-rotate-45', 'translate-x-0.5', 'translate-y-0.5');
        } else {
            menu.classList.add('hidden');
            line1.classList.remove('rotate-45', 'translate-x-0.5', '-translate-y-0.5');
            line2.classList.remove('opacity-0');
            line3.classList.remove('-rotate-45', 'translate-x-0.5', 'translate-y-0.5');
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const nav = document.getElementById('navbar');
        if (nav) {
            window.addEventListener('scroll', () => {
                if (window.scrollY > 20) {
                    nav.classList.add('top-2');
                    nav.classList.remove('top-4');
                } else {
                    nav.classList.add('top-4');
                    nav.classList.remove('top-2');
                }
            }, { passive: true });
        }
    });
</script>
