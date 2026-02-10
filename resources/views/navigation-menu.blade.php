<nav x-data="{ open: false }" class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20"> <div class="flex">
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="transform hover:scale-110 transition-transform duration-300">
                        
                    </a>
                </div>

                <div class="hidden space-x-6 sm:-my-px sm:ml-12 sm:flex">
                    @php
                        $navItems = [
                            ['route' => 'home', 'label' => 'Home'],
                            ['route' => 'feeds', 'label' => 'Feeds'],
                            ['route' => 'posts.create', 'label' => 'Create'],
                            ['route' => 'posts.index', 'label' => 'Gallery'],
                        ];
                    @endphp

                    @foreach($navItems as $item)
                        <a href="{{ route($item['route']) }}"
                           class="inline-flex items-center px-1 pt-1 text-xs font-black uppercase tracking-widest italic transition-all duration-300 {{ request()->routeIs($item['route']) ? 'text-[#FF0050] border-b-2 border-[#FF0050]' : 'text-gray-400 hover:text-gray-800 hover:border-b-2 hover:border-gray-200' }}">
                            {{ __($item['label']) }}
                        </a>
                    @endforeach

                    @can('viewAny', auth()->user())
                    <a href="{{ route('users.index') }}"
                       class="inline-flex items-center px-4 my-5 text-[10px] font-black uppercase tracking-tighter bg-gray-900 text-white rounded-xl shadow-lg shadow-gray-200 hover:bg-black transition-all italic">
                        {{ __('Admin') }}
                    </a>
                    @endcan
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ml-6 space-x-4">
                <div class="ml-3 relative">
                    <x-jet-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="flex items-center text-sm border-2 border-transparent rounded-2xl focus:outline-none transition group">
                                <div class="p-0.5 rounded-2xl bg-gradient-to-tr from-[#FF0050] to-[#8338ec]">
                                    <img class="h-9 w-9 rounded-[14px] object-cover border-2 border-white" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                                </div>
                                <span class="ml-3 text-sm font-bold text-gray-700 group-hover:text-black transition-colors">{{ Auth::user()->name }}</span>
                                <svg class="ml-1 h-4 w-4 text-gray-400 group-hover:text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="w-48 p-2">
                                <div class="block px-4 py-2 text-[10px] font-black text-gray-400 uppercase tracking-widest italic">{{ __('Account') }}</div>

                                <x-jet-dropdown-link href="{{ route('profile.show') }}" class="rounded-xl font-bold text-gray-700 hover:bg-gray-50 hover:text-[#8338ec]">
                                    {{ __('My Profile') }}
                                </x-jet-dropdown-link>

                                <div class="border-t border-gray-100 my-1"></div>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-jet-dropdown-link href="{{ route('logout') }}" class="rounded-xl font-bold text-red-500 hover:bg-red-50"
                                             onclick="event.preventDefault(); this.closest('form').submit();">
                                        {{ __('Sign Out') }}
                                    </x-jet-dropdown-link>
                                </form>
                            </div>
                        </x-slot>
                    </x-jet-dropdown>
                </div>
            </div>

            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-xl text-gray-400 bg-gray-50 hover:text-gray-500 transition-all">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white border-t border-gray-50 animate-fade-in-down">
        <div class="pt-4 pb-6 space-y-2 px-4">
            @foreach($navItems as $item)
                <a href="{{ route($item['route']) }}" class="block px-4 py-3 rounded-2xl text-base font-black italic uppercase tracking-widest {{ request()->routeIs($item['route']) ? 'bg-gradient-to-r from-[#FF0050] to-[#8338ec] text-white shadow-lg' : 'text-gray-500 hover:bg-gray-50' }}">
                    {{ __($item['label']) }}
                </a>
            @endforeach

            <div class="pt-4 mt-4 border-t border-gray-100">
                <div class="flex items-center px-4 mb-4">
                    <img class="h-10 w-10 rounded-xl object-cover" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                    <div class="ml-3">
                        <div class="font-black text-gray-800 italic uppercase">{{ Auth::user()->name }}</div>
                        <div class="font-medium text-xs text-gray-400">{{ Auth::user()->email }}</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-3 rounded-2xl text-red-500 font-black italic uppercase tracking-widest hover:bg-red-50 transition-all">
                        {{ __('Log Out') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
