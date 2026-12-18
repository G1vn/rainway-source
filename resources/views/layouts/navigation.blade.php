<html>
<head>
@yield('title')
<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo-nav class="rainway" />
                    </a>
                </div>
                
                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Home') }}
                    </x-nav-link>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                    <x-nav-link href="/shop" :active="request()->is('shop')">
                        {{ __('Catalog') }}
                    </x-nav-link>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                    <x-nav-link :href="route('games')" :active="request()->routeIs('games')">
                        {{ __('Games') }}
                    </x-nav-link>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                    <x-nav-link :href="route('users')" :active="request()->routeIs('users')">
                        {{ __('Users') }}
                    </x-nav-link>
                </div>
                
                <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                    <x-nav-link href="/forum" :active="Request::is('forum*')">
                        {{ __('Forum') }}
                    </x-nav-link>
                </div>
                
                <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                    <x-nav-link :href="route('download')" :active="request()->routeIs('download')">
                        {{ __('Download') }}
                    </x-nav-link>
                </div>
                
                @if ( Auth::user()->admin == 1 )
                    <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                        <x-nav-link :href="route('adminpanel')" :active="request()->routeIs('adminpanel')">
                            {{ __('Admin Panel') }}
                        </x-nav-link>
                    </div>
                @endif
            </div>

            <!-- Classic RONIX top-right account controls -->
            <div class="hidden sm:flex sm:items-center sm:ml-6" style="gap:10px;">
                <a href="#" title="Notifications" aria-label="Notifications" onclick="return false;"
                   style="position:relative;display:inline-flex;align-items:center;justify-content:center;width:28px;height:32px;color:#555;text-decoration:none;">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true">
                        <path d="M12 22a2.25 2.25 0 0 0 2.24-2h-4.48A2.25 2.25 0 0 0 12 22Zm7-6-1.5-2V10a5.5 5.5 0 0 0-4.5-5.41V4a1 1 0 1 0-2 0v.59A5.5 5.5 0 0 0 6.5 10v4L5 16v1h14v-1Z"/>
                    </svg>
                    <span style="position:absolute;top:1px;right:0;min-width:12px;height:12px;padding:0 2px;border-radius:7px;background:#e53935;color:#fff;font-size:9px;line-height:12px;text-align:center;font-weight:700;">0</span>
                </a>
                <span style="color:#0875ad;font-weight:800;">R$</span>
                <span style="color:#333;">{{ number_format((int) Auth::user()->ronix_robux) }}</span>
                <a href="{{ route('settings') }}" title="Settings" aria-label="Settings"
                   style="display:inline-flex;align-items:center;justify-content:center;width:34px;height:34px;color:#333;background:#f2f2f2;border:1px solid #ccc;border-radius:4px;text-decoration:none;font-size:22px;line-height:1;">
                    ⚙
                </a>
            </div>

            <!-- Hamburger -->
            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Home') }}
            </x-responsive-nav-link>
        </div>

        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('games')" :active="request()->routeIs('games')">
                {{ __('Games') }}
            </x-responsive-nav-link>
        </div>
        
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('users')" :active="request()->routeIs('users')">
                {{ __('Users') }}
            </x-responsive-nav-link>
        </div>
        
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link href="/forum" :active="Request::is('forum*')">
                {{ __('Forum') }}
            </x-responsive-nav-link>
        </div>
        
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link href="/shop" :active="request()->is('shop')">
                Catalog
            </x-responsive-nav-link>
        </div>

        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('download')" :active="request()->routeIs('download')">
                {{ __('Download') }}
            </x-responsive-nav-link>
        </div>
        
        @if ( Auth::user()->admin == 1 )
            <div class="pt-2 pb-3 space-y-1">
                <x-responsive-nav-link :href="route('adminpanel')" :active="request()->routeIs('adminpanel')">
                    {{ __('Admin Panel') }}
                </x-responsive-nav-link>
            </div>
        @endif
        
        <div class="pt-2 pb-3 space-y-1" style="display:flex;align-items:center;gap:18px;padding-left:16px;">
            <a href="#" onclick="return false;" aria-label="Notifications" title="Notifications" style="display:inline-flex;align-items:center;gap:6px;color:#555;text-decoration:none;">
                <span aria-hidden="true">🔔</span><span style="font-size:12px;color:#e53935;font-weight:700;">0</span>
            </a>
            <span style="color:#0875ad;font-weight:800;">R$</span>
            <span style="color:#333;">{{ number_format((int) Auth::user()->ronix_robux) }}</span>
            <a href="{{ route('settings') }}" title="Settings" aria-label="Settings" style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;color:#333;background:#f2f2f2;border:1px solid #ccc;border-radius:4px;text-decoration:none;font-size:20px;">⚙</a>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('settings')">
                    {{ __('Settings') }}
                </x-responsive-nav-link>
                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
                
                <!-- Discord Link -->
                <x-responsive-nav-link href="https://discord.gg/B7KsMcEY4A">
                    {{ __('Discord') }}
                </x-responsive-nav-link>
            </div>
        </div>
    </div>
</nav>

<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 py-0 py-md-0">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
            <div class="flex-shrink-0 flex items-center">
                    <x-nav-link href="/shop" :active="request()->is('shop')">
                        Catalog
                    </x-nav-link>
                </div>
                <div class="flex-shrink-0 flex items-center">
                    <x-nav-link style="position:relative; left:7px;" :href="route('avatar')" :active="request()->routeIs('avatar')">
                        Avatar
                    </x-nav-link>
                </div>
                <div class="flex-shrink-0 flex items-center">
                    <x-nav-link style="position:relative; left:14px;" href="/public/profile?id={{ Auth::user()->id }}" :active="request()->routeIs('profile')">
                        Profile
                    </x-nav-link>
                </div>
            </div>
        </div>
    </div>
</nav>

</head>
</html>