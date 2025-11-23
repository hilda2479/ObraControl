<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar Obra: <span class="text-oc-rust">{{ $obra->nombre }}</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <h3 class="text-lg font-semibold mb-4">Detalles de la Obra</h3>

                    <form action="{{ route('obras.update.manual', $obra->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label for="nombre" class="block text-sm font-medium text-gray-700">Nombre de la Obra *</label>
                            <input type="text" name="nombre" id="nombre"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                value="{{ old('nombre', $obra->nombre) }}" {{-- <-- Relleno --}}
                                required>
                        </div>

                        <div class="mb-4">
                            <label for="cliente" class="block text-sm font-medium text-gray-700">Cliente *</label>
                            <input type="text" name="cliente" id="cliente"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                value="{{ old('cliente', $obra->cliente) }}" {{-- <-- Relleno --}}
                                required>
                        </div>

                        <div class="mb-4">
                            <label for="ubicacion" class="block text-sm font-medium text-gray-700">Ubicación (Dirección)</label>
                            <textarea name="ubicacion" id="ubicacion" rows="3"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('ubicacion', $obra->ubicacion) }}</textarea> {{-- <-- Relleno --}}
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="fecha_inicio" class="block text-sm font-medium text-gray-700">Fecha de Inicio *</label>
                                <input type="date" name="fecha_inicio" id="fecha_inicio"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    value="{{ old('fecha_inicio', $obra->fecha_inicio->format('Y-m-d')) }}" {{-- <-- Relleno con formato --}}
                                    required>
                            </div>
                            <div>
                                <label for="fecha_estimada_termino" class="block text-sm font-medium text-gray-700">Fecha Estimada de Término *</label>
                                <input type="date" name="fecha_estimada_termino" id="fecha_estimada_termino"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    value="{{ old('fecha_estimada_termino', $obra->fecha_estimada_termino->format('Y-m-d')) }}" {{-- <-- Relleno con formato --}}
                                    required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="coste_estimado" class="block text-sm font-medium text-gray-700">Coste Estimado (Presupuesto) *</l>
                                <div class="relative mt-1 rounded-md shadow-sm">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                        <span class="text-gray-500 sm:text-sm">$</span>
                                    </div>
                                    <input type="number" name="coste_estimado" id="coste_estimado" step="0.01" min="0"
                                        class="block w-full rounded-md border-gray-300 pl-7 pr-12 focus:border-indigo-500 focus:ring-indigo-500"
                                        placeholder="0.00"
                                        value="{{ old('coste_estimado', $obra->coste_estimado) }}" {{-- <-- Relleno --}}
                                        required>
                                </div>
                        </div>

                        <div class="flex items-center justify-end mt-8 space-x-4">

                            <a href="{{ route('obras.show', $obra) }}" {{-- <-- Apunta a 'detalles' --}}
                                class="px-6 py-3 rounded-lg font-medium text-gray-800 bg-white border border-gray-300 shadow-sm hover:shadow-md hover:bg-gray-100 active:scale-[0.98] transition-all duration-200">
                                Cancelar
                            </a>

                            <button type="submit"
                                class="px-6 py-3 rounded-lg font-medium text-gray-800 bg-white border border-gray-300 shadow-sm hover:shadow-md hover:bg-gray-100 active:scale-[0.98] transition-all duration-200">
                                Actualizar Obra
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>