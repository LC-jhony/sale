<div x-data="{ open: false }" class="relative border-t border-stone-4 dark:border-stone-800">
    <button @click="open = !open"
        class="flex items-center gap-3 w-full px-3 py-2 text-sm font-medium text-stone-500 hover:text-stone-900 dark:text-stone-400 dark:hover:text-stone-100 bg-transparent hover:bg-stone-200/20 dark:hover:bg-stone-800/30 rounded-lg transition-all duration-200">
        <div
            class="shrink-0 w-9 h-9 rounded-lg bg-gray-800 dark:bg-stone-800 flex items-center justify-center text-[10px] font-bold text-white dark:text-stone-400 ring-1 ring-stone-900/5 dark:ring-white/5">
            {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 2)) }}
        </div>
        <span class="truncate transition-colors duration-200">{{ Auth::user()->name ?? 'Usuario' }}</span>
        <svg class="w-3.5 h-3.5 ml-auto text-stone-400 transition-transform duration-200" :class="{ 'rotate-180': open }"
            fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </button>

    <div x-show="open" @click.away="open = false" x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 translate-y-1 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-1 scale-95"
        class="absolute bottom-full left-0 right-0 z-10 mb-2 bg-white dark:bg-stone-900 rounded-xl border border-stone-200 dark:border-stone-800 shadow-xl shadow-stone-900/5 dark:shadow-none ring-1 ring-stone-900/5 dark:ring-white/5">
        <div class="p-1.5">
            <div class="py-3 px-4 border-t border-gray-200 dark:border-gray-600 grid grid-cols-3 gap-3">
                <button
                    class="flex w-full items-center gap-3 px-3 py-2 text-start text-sm leading-5 hover:bg-gray-100 dark:hover:bg-gray-800 focus:outline-none rounded-lg focus:bg-gray-100 dark:focus:bg-gray-800 transition duration-150 ease-in-out"
                    :class="theme === 'light' ? 'text-gray-900 font-medium' :
                        'text-gray-700 font-normal dark:text-gray-400 dark:font-normal'"
                    @click="lightMode()">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                    </svg>
                </button>
                <button
                    class="flex w-full items-center gap-3 px-3 py-2 text-start text-sm leading-5 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-800 transition duration-150 ease-in-out"
                    :class="theme === 'dark' ? 'dark:text-gray-100 dark:font-medium' :
                        'text-gray-700 font-normal dark:text-gray-400 dark:font-normal'"
                    @click="darkMode()">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                    </svg>
                </button>
                <button
                    class="flex w-full items-center gap-3 px-3 py-2 text-start text-sm leading-5 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-800 transition duration-150 ease-in-out"
                    :class="theme === undefined ? 'text-gray-900 font-medium dark:text-gray-100 dark:font-medium' :
                        'text-gray-700 font-normal dark:text-gray-400 dark:font-normal'"
                    @click="systemMode()">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 17.25v1.007a3 3 0 0 1-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0 1 15 18.257V17.25m6-12V15a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 15V5.25m18 0A2.25 2.25 0 0 0 18.75 3H5.25A2.25 2.25 0 0 0 3 5.25m18 0V12a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 12V5.25" />
                    </svg>

                </button>
            </div>
            <x-dropdown-link :href="route('profile.edit')">
                {{ __('Profile') }}
            </x-dropdown-link>

            <!-- Authentication -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <x-dropdown-link :href="route('logout')"
                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                    {{ __('Log Out') }}
                </x-dropdown-link>
            </form>
        </div>
    </div>
</div>
