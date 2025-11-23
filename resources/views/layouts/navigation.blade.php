<nav x-data="{ open: false }" class="oc-navbar fixed">
    <div class="px-4 sm:px-6 lg:px-8">
        <div class="flex justify-end items-center h-16">
            <!-- Botón de Notificaciones -->
            <x-dropdown align="right" width="60"> <x-slot name="trigger">
                    <button class="nav-link-item p-2 rounded-full hover:text-oc-rust transition duration-150 ease-in-out relative">
                        <span class="sr-only">Ver notificaciones</span>
                        
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>

                        @if(Auth::user()->unreadNotifications->count() > 0)
                            <span class="absolute top-1 right-1 inline-flex items-center justify-center px-1.5 py-0.5 text-xs font-bold leading-none text-white transform translate-x-1/4 -translate-y-1/4 bg-red-600 rounded-full">
                                {{ Auth::user()->unreadNotifications->count() }}
                            </span>
                        @endif
                    </button>
                </x-slot>

                <x-slot name="content">
                    <div class="px-4 py-2 border-b border-gray-100 font-semibold text-gray-700">
                        Notificaciones
                    </div>

                    <div class="max-h-64 overflow-y-auto">
                        @forelse(Auth::user()->unreadNotifications as $notification)
                            <x-dropdown-link :href="$notification->data['url'] ?? '#'" class="border-b border-gray-50 bg-gray-50">
                                <div class="text-sm font-medium text-gray-800">
                                    {{ $notification->data['mensaje'] }}
                                </div>
                                <div class="text-xs text-gray-500">
                                    {{ $notification->created_at->diffForHumans() }}
                                </div>
                            </x-dropdown-link>
                        @empty
                            <div class="px-4 py-4 text-sm text-gray-500 text-center">
                                No tienes notificaciones nuevas.
                            </div>
                        @endforelse
                    </div>

                    @if(Auth::user()->unreadNotifications->count() > 0)
                        <div class="border-t border-gray-100">
                            <form method="POST" action="{{ route('notifications.readAll') }}">
                                @csrf
                                <button type="submit" class="block w-full px-4 py-2 text-xs text-center text-blue-600 hover:bg-gray-100 transition">
                                    Marcar todas como leídas
                                </button>
                            </form>
                        </div>
                    @endif
                </x-slot>
            </x-dropdown>

            <!-- Dropdown de Usuario -->
            <x-dropdown align="right" width="48">
                <x-slot name="trigger">
                    <button
                        class="inline-flex items-center text-sm leading-4 font-medium rounded-md focus:outline-none transition ease-in-out duration-150 dropdown-trigger-btn">
                        <div class="nav-link-item">{{ Auth::user()->name }}</div>
                        <div class="ml-1 nav-link-item">
                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                      d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                      clip-rule="evenodd"/>
                            </svg>
                        </div>
                    </button>
                </x-slot>

                <x-slot name="content">
                    <x-dropdown-link :href="route('profile.edit')">
                        {{ __('Perfil') }}
                    </x-dropdown-link>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-dropdown-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();"
                            class="text-oc-gray hover:bg-red-50 hover:text-red-600">
                            {{ __('Cerrar Sesión') }}
                        </x-dropdown-link>
                    </form>
                </x-slot>
            </x-dropdown>
        </div>
    </div>
</nav>
