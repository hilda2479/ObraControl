<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Añadir Nuevo Colaborador') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 md:p-8 text-gray-900">

                    <form action="{{ route('colaboradores.store') }}" method="POST">
                        @csrf <div class="mb-4">
                            <label for="nombre_completo" class="block text-sm font-medium text-gray-700">Nombre Completo *</label>
                            <input type="text" name="nombre_completo" id="nombre_completo"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                value="{{ old('nombre_completo') }}" required>
                        </div>

                        <div class="mb-4">
                            <label for="puesto" class="block text-sm font-medium text-gray-700">Puesto / Rol *</label>
                            <input type="text" name="puesto" id="puesto"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Ej: Residente de Obra, Albañil, Arquitecto"
                                value="{{ old('puesto') }}" required>
                        </div>

                        <div class="mb-4">
                            <label for="email" class="block text-sm font-medium text-gray-700">Email (Opcional)</label>
                            <input type="email" name="email" id="email"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                value="{{ old('email') }}">
                        </div>

                        <div class="mb-4">
                            <label for="telefono" class="block text-sm font-medium text-gray-700">Teléfono (Opcional)</label>
                            <input type="tel" name="telefono" id="telefono"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                value="{{ old('telefono') }}">
                        </div>


                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('colaboradores.index') }}" 
                                class="px-6 py-3 rounded-lg font-medium
                                        text-gray-800 bg-white
                                        border border-gray-300
                                        shadow-sm hover:shadow-md
                                        hover:bg-gray-100 active:scale-[0.98]
                                        transition-all duration-200">
                                Cancelar
                            </a>
                            <button type="submit"
                                class="px-6 py-3 rounded-lg font-medium
                                        text-gray-800 bg-white
                                        border border-gray-300
                                        shadow-sm hover:shadow-md
                                        hover:bg-gray-100 active:scale-[0.98]
                                        transition-all duration-200">
                                Guardar colaborador
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>