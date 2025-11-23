<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

                @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <strong class="font-bold">¡Éxito!</strong>
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
                @endif
                <!-- Encabezado de la Sección y Botón -->
                <div class="flex justify-between items-center mb-6 px-4 sm:px-0">
                    <h2 class="dashboard-title">{{ __('Mis Obras') }}</h2>

                    <a href="{{ route('obras.create') }}" class="btn-create-obra">
                        + Crear Nueva Obra
                    </a>
                </div>

                <!-- Contenedor del Listado -->
                <div class="bg-white overflow-hidden listado-container sm:rounded-lg">
                    <div class="p-6 text-gray-900">

                        @if($obras->isEmpty())
                        <div class="text-center py-10">
                            <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h4a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                            <p class="text-gray-500 empty-message text-lg">
                                No tienes ninguna obra registrada.
                            </p>
                        </div>
                        @else
                        <!-- Título de la lista más sutil -->
                        <h3 class="text-lg font-semibold mb-6 pb-2 text-oc-gray border-b border-gray-100">{{ __('Listado de tus obras') }}</h3>

                        <div class="space-y-4">
                            @foreach($obras as $obra)
                            <div class="obra-card p-4 flex flex-col md:flex-row justify-between items-start md:items-center">
                                <!-- Información principal -->
                                <div class="flex-grow">
                                    <h4 class="obra-title">{{ $obra->nombre }}</h4>
                                    <p class="text-sm text-gray-600 mt-1">
                                        <strong>{{ __('Cliente:') }}</strong> {{ $obra->cliente }}
                                    </p>
                                    <p class="text-sm text-gray-600">
                                        <strong>{{ __('Estado:') }}</strong> <span class="font-medium text-oc-rust">{{ $obra->estado }}</span>
                                    </p>
                                </div>

                                <!-- Costo y Detalles -->
                                <div class="mt-4 md:mt-0 md:text-right flex flex-col items-start md:items-end">
                                    <p class="text-sm font-medium text-gray-700 uppercase">{{ __('Coste Actual:') }}</p>
                                    <span class="text-2xl obra-cost">${{ number_format($obra->coste_actual, 2) }}</span>

                                    <a href="{{ route('obras.show', $obra) }}" class="text-sm text-oc-rust hover:underline mt-2">
                                        {{ __('Ver Detalles') }}
                                    </a>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>
</x-app-layout>