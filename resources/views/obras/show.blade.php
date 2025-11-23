<x-app-layout>

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detalle de la Obra: <span class="text-oc-rust">{{ $obra->nombre }}</span>
            </h2>
            <a href="{{ route('dashboard') }}" class="text-sm text-gray-500 hover:text-oc-rust">
                &larr; Volver al Listado
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                <strong class="font-bold">¡Éxito!</strong>
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 md:p-8 text-gray-900">

                    <div class="flex justify-end mb-6 space-x-2">
                        <a href="{{ route('obras.edit.manual', $obra->id) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Editar Obra
                        </a>

                        <div x-data>
                            <button x-on:click.prevent="$dispatch('open-modal', 'confirm-obra-deletion')"
                                class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                Eliminar
                            </button>
                        </div>

                        <x-modal name="confirm-obra-deletion" focusable>
                            <<form method="POST" action="{{ route('obras.destroy.manual', $obra->id) }}" class="p-6">
                                @csrf @method('DELETE')

                                <h2 class="text-lg font-medium text-gray-900">
                                    ¿Estás seguro de que quieres eliminar esta obra?
                                </h2>
                                <p class="mt-1 text-sm text-gray-600">
                                    Se perderán todos los datos permanentemente.
                                </p>

                                <div class="mt-6 flex justify-end">
                                    <x-secondary-button x-on:click="$dispatch('close')">Cancelar</x-secondary-button>
                                    <x-danger-button class="ml-3" type="submit">Sí, Eliminar Obra</x-danger-button>
                                </div>
                                </form>
                        </x-modal>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                        {{-- Información Principal --}}
                        <div class="md:col-span-2 space-y-4">
                            <div>
                                <h3 class="text-lg font-semibold text-oc-gray">Información Principal</h3>
                                <dl class="mt-2 border-t border-b border-gray-200 divide-y divide-gray-200">

                                    <div class="py-3 flex justify-between text-sm">
                                        <dt class="text-gray-500">Cliente</dt>
                                        <dd class="text-gray-900 font-medium">{{ $obra->cliente }}</dd>
                                    </div>

                                    <div class="py-3 flex justify-between text-sm">
                                        <dt class="text-gray-500">Fecha de Inicio</dt>
                                        <dd class="text-gray-900 font-medium">
                                            {{ \Carbon\Carbon::parse($obra->fecha_inicio)->format('d/m/Y') }}
                                        </dd>
                                    </div>

                                    <div class="py-3 flex justify-between text-sm">
                                        <dt class="text-gray-500">Fecha Estimada de Término</dt>
                                        <dd class="text-gray-900 font-medium">
                                            {{ \Carbon\Carbon::parse($obra->fecha_estimada_termino)->format('d/m/Y') }}
                                        </dd>
                                    </div>

                                    <div class="py-3 flex justify-between text-sm">
                                        <dt class="text-gray-500">Ubicación</dt>
                                        <dd class="text-gray-900 font-medium text-right">
                                            {{ $obra->ubicacion ?? 'No especificada' }}
                                        </dd>
                                    </div>

                                </dl>
                            </div>
                        </div>

                        {{-- Costos --}}
                        <div class="md:col-span-1 space-y-4">
                            <div>
                                <h3 class="text-lg font-semibold text-oc-gray">Costos y Avance</h3>

                                <div class="mt-2 bg-gray-50 p-4 rounded-lg border border-gray-200">
                                    <p class="text-sm font-medium text-gray-500">Coste Estimado</p>
                                    <p class="text-3xl font-bold text-gray-900">
                                        ${{ number_format($obra->coste_estimado, 2) }}
                                    </p>
                                </div>

                                <div class="mt-3 bg-green-50 p-4 rounded-lg border border-green-200">
                                    <p class="text-sm font-medium text-green-700">Coste Actual</p>
                                    <p class="text-3xl font-bold text-green-800">
                                        ${{ number_format($obra->coste_actual, 2) }}
                                    </p>
                                </div>
                            </div>

                            <div>
                                <h3 class="text-lg font-semibold text-oc-gray">Estado</h3>

                                <dl class="mt-2 border-t border-b border-gray-200 divide-y divide-gray-200">

                                    <div class="py-3 flex justify-between text-sm">
                                        <dt class="text-gray-500">Estado</dt>
                                        <dd class="font-medium text-oc-rust">{{ $obra->estado }}</dd>
                                    </div>

                                    <div class="py-3 flex justify-between text-sm">
                                        <dt class="text-gray-500">Avance</dt>
                                        <dd class="text-gray-900 font-medium">{{ $obra->avance }}%</dd>
                                    </div>

                                </dl>
                            </div>
                        </div>

                    </div>

                    <div class="md:col-span-3 bg-white p-6 rounded-lg border border-gray-200 shadow-sm mt-6">

                        <h3 class="text-lg font-semibold text-oc-gray mb-4">
                            Colaboradores Asignados ({{ $colaboradores_asignados->count() }} / 2)
                        </h3>

                        <div class="space-y-3 mb-6">
                            @forelse($colaboradores_asignados as $colaborador)
                            <div class="flex justify-between items-center p-3 bg-gray-50 rounded-md border">

                                <div>
                                    <p class="font-semibold text-gray-800">{{ $colaborador->nombre_completo }}</p>
                                    <p class="text-sm text-gray-600">{{ $colaborador->puesto }}</p>
                                </div>

                                <form action="{{ route('obras.eliminar_colaborador', [$obra, $colaborador]) }}"
                                    method="POST" class="ml-4">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                        class="text-xs text-red-500 hover:text-red-700 font-bold underline">
                                        Quitar
                                    </button>
                                </form>

                            </div>
                            @empty
                            <p class="text-sm text-gray-500">Aún no hay colaboradores asignados.</p>
                            @endforelse
                        </div>

                        {{-- Asignar nuevo colaborador --}}
                        @if($colaboradores_asignados->count() < 2)

                            <form action="{{ route('obras.asignar_colaborador', $obra) }}" method="POST">
                            @csrf

                            <h4 class="font-medium text-gray-700 mb  -2">Asignar nuevo colaborador</h4>

                            @if($colaboradores_disponibles->isEmpty())
                            <p class="text-sm text-gray-500">
                                No hay más colaboradores disponibles.
                                <a href="{{ route('colaboradores.create') }}"
                                    class="text-oc-rust hover:underline">Añade uno</a>.
                            </p>
                            @else

                            <div class="flex space-x-2">
                                <select name="colaborador_id"
                                    class="block w-full rounded-md border-gray-300 shadow-sm">
                                    <option value="">Selecciona...</option>

                                    @foreach($colaboradores_disponibles as $colaborador)
                                    <option value="{{ $colaborador->id }}">
                                        {{ $colaborador->nombre_completo }} ({{ $colaborador->puesto }})
                                    </option>
                                    @endforeach
                                </select>

                                <button type="submit"
                                    class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                    Asignar
                                </button>
                            </div>

                            @endif
                            </form>

                            @else

                            <p class="text-sm font-semibold text-oc-rust p-3 bg-orange-50 border border-orange-200 rounded-md">
                                Límite de colaboradores alcanzado.
                            </p>

                            @endif

                    </div>
                    <div class="md:col-span-3 bg-white p-6 rounded-lg border border-gray-200 shadow-sm mt-6">

                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold text-oc-gray">Historial de Gastos</h3>

                            <div x-data>
                                <button
                                    x-on:click.prevent="$dispatch('open-modal', 'registrar-gasto')"
                                    class="btn-create-obra">
                                    + Registrar Gasto
                                </button>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">

                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Descripción</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Categoría</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Cant.</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Precio U.</th>
                                        <th class="px-4 py-3 text-right text-xs font-bold text-gray-700 uppercase">Total</th>
                                    </tr>
                                </thead>

                                <tbody class="bg-white divide-y divide-gray-200">

                                    @forelse($costos as $costo)
                                    <tr>
                                        <td class="px-4 py-3 text-sm text-gray-600 whitespace-nowrap">
                                            {{ \Carbon\Carbon::parse($costo->fecha_gasto)->format('d/m/Y') }}
                                        </td>

                                        <td class="px-4 py-3 text-sm text-gray-900 font-medium">{{ $costo->descripcion }}</td>

                                        <td class="px-4 py-3 text-sm text-gray-600">
                                            <span class="px-2 py-1 text-xs rounded-full bg-gray-100 border border-gray-300">
                                                {{ $costo->categoria }}
                                            </span>
                                        </td>

                                        <td class="px-4 py-3 text-sm text-gray-600 text-right">
                                            {{ $costo->cantidad }} {{ $costo->unidad }}
                                        </td>

                                        <td class="px-4 py-3 text-sm text-gray-600 text-right">
                                            ${{ number_format($costo->precio_unitario, 2) }}
                                        </td>

                                        <td class="px-4 py-3 text-sm text-green-700 font-bold text-right">
                                            ${{ number_format($costo->monto_total, 2) }}
                                        </td>
                                    </tr>

                                    @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                            No hay gastos registrados.
                                        </td>
                                    </tr>
                                    @endforelse

                                </tbody>

                            </table>
                        </div>
                    </div>

                    <x-modal name="registrar-gasto" focusable>
                        <form method="POST" action="{{ route('costos.store', $obra) }}" class="p-6">
                            @csrf

                            <h2 class="text-lg font-medium text-gray-900 mb-4">
                                Registrar Nuevo Gasto
                            </h2>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700">Descripción *</label>
                                    <input type="text" name="descripcion" required
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                                        placeholder="Ej: 50 Bultos de Cemento">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Categoría *</label>
                                    <select name="categoria" required
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                        <option value="Materiales">Materiales</option>
                                        <option value="Mano de Obra">Mano de Obra</option>
                                        <option value="Maquinaria">Maquinaria</option>
                                        <option value="Administrativos">Administrativos</option>
                                        <option value="Otros">Otros</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Fecha *</label>
                                    <input type="date" name="fecha_gasto" required value="{{ date('Y-m-d') }}"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Cantidad *</label>
                                    <input type="number" name="cantidad" step="0.01" required
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                                        placeholder="Ej: 10">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Unidad *</label>
                                    <input type="text" name="unidad" required
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                                        placeholder="Ej: bultos">
                                </div>

                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700">Precio Unitario ($) *</label>
                                    <input type="number" name="precio_unitario" step="0.01" required
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                                        placeholder="0.00">
                                </div>

                            </div>

                            <div class="mt-6 flex justify-end">
                                <x-secondary-button x-on:click="$dispatch('close')">Cancelar</x-secondary-button>
                                <button type="submit" class="ml-3 btn-industrial text-sm">Guardar Gasto</button>
                            </div>

                        </form>
                    </x-modal>

                    <div class="md:col-span-3 bg-white p-6 rounded-lg border border-gray-200 shadow-sm mt-6">

                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-lg font-semibold text-oc-gray">Cronograma y Avance</h3>

                            <div x-data>
                                <button x-on:click.prevent="$dispatch('open-modal', 'crear-fase')"
                                    class="btn-create-obra">
                                    + Nueva Fase
                                </button>
                            </div>
                        </div>

                        <div class="space-y-6">

                            @forelse($fases as $fase)

                            <div class="border-b border-gray-100 pb-4">

                                {{-- Encabezado Fase --}}
                                <div class="flex justify-between items-end mb-2">

                                    <div>
                                        <h4 class="font-bold text-gray-800 text-lg">{{ $fase->nombre }}</h4>
                                        <p class="text-xs text-gray-500">
                                            {{ \Carbon\Carbon::parse($fase->fecha_inicio)->format('d M') }} -
                                            {{ \Carbon\Carbon::parse($fase->fecha_fin)->format('d M Y') }}

                                            {{-- estado --}}
                                            <span class="ml-2 px-2 py-0.5 rounded text-xs border 
                                                    @if($fase->estado === 'Completado') bg-green-100 text-green-700 border-green-200
                                                    @elseif($fase->estado === 'En Curso') bg-blue-100 text-blue-700 border-blue-200
                                                    @elseif($fase->estado === 'Atrasado') bg-red-100 text-red-700 border-red-200
                                                    @else bg-gray-100 text-gray-600 border-gray-200 @endif">
                                                {{ $fase->estado }}
                                            </span>
                                        </p>
                                    </div>

                                    <div class="text-right">
                                        <span class="text-2xl font-bold" style="color: var(--oc-rust);">{{ $fase->progreso }}%</span>

                                        <div x-data class="mt-1">
                                            <button x-on:click.prevent="$dispatch('open-modal', 'update-fase-{{ $fase->id }}')"
                                                class="text-sm text-blue-600 hover:underline mr-2">
                                                Actualizar
                                            </button>

                                            <button x-on:click.prevent="$dispatch('open-modal', 'delete-fase-{{ $fase->id }}')"
                                                class="text-sm text-red-600 hover:underline">
                                                Eliminar
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="w-full bg-gray-200 rounded-full h-4 overflow-hidden mb-4">
                                    <div class="h-4 rounded-full transition-all duration-500"
                                        style="width: {{ $fase->progreso }}%; background-color: var(--oc-rust);"></div>
                                </div>

                                <x-modal name="update-fase-{{ $fase->id }}" focusable>
                                    <form method="POST" action="{{ route('fases.update', $fase) }}" class="p-6">
                                        @csrf @method('PATCH')
                                        <h2 class="text-lg font-medium text-gray-900 mb-4">Actualizar: {{ $fase->nombre }}</h2>
                                        <div class="mb-4">
                                            <label class="block text-sm font-medium text-gray-700">Estado</label>
                                            <select name="estado" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                                <option value="Pendiente" {{ $fase->estado == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                                                <option value="En Curso" {{ $fase->estado == 'En Curso' ? 'selected' : '' }}>En Curso</option>
                                                <option value="Completado" {{ $fase->estado == 'Completado' ? 'selected' : '' }}>Completado</option>
                                                <option value="Atrasado" {{ $fase->estado == 'Atrasado' ? 'selected' : '' }}>Atrasado</option>
                                            </select>
                                        </div>
                                        <div class="mb-4">
                                            <label class="block text-sm font-medium text-gray-700">Porcentaje (0-100)</label>
                                            <input type="number" name="progreso" min="0" max="100" value="{{ $fase->progreso }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        </div>
                                        <div class="flex justify-end">
                                            <x-secondary-button x-on:click="$dispatch('close')">Cancelar</x-secondary-button>
                                            <button type="submit" class="btn-create-obra">Guardar</button>
                                        </div>
                                    </form>
                                </x-modal>

                                <x-modal name="delete-fase-{{ $fase->id }}" focusable>
                                    <form method="POST" action="{{ route('fases.destroy', $fase) }}" class="p-6">
                                        @csrf
                                        @method('DELETE')

                                        <h2 class="text-lg font-medium text-gray-900">
                                            ¿Eliminar la fase "{{ $fase->nombre }}"?
                                        </h2>

                                        <p class="mt-1 text-sm text-gray-600">
                                            Esta acción no se puede deshacer.
                                        </p>

                                        <div class="mt-6 flex justify-end">
                                            <x-secondary-button x-on:click="$dispatch('close')">
                                                Cancelar
                                            </x-secondary-button>

                                            <x-danger-button class="ml-3" type="submit">
                                                Sí, Eliminar Fase
                                            </x-danger-button>
                                        </div>
                                    </form>
                                </x-modal>

                            </div>

                            <x-modal name="update-fase-{{ $fase->id }}" focusable>
                                <form method="POST" action="{{ route('fases.update', $fase) }}" class="p-6">
                                    @csrf @method('PATCH')

                                    <h2 class="text-lg font-medium text-gray-900 mb-4">
                                        Actualizar: {{ $fase->nombre }}
                                    </h2>

                                    <div class="mb-4">
                                        <label class="block text-sm font-medium text-gray-700">Estado</label>
                                        <select name="estado"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                            <option value="Pendiente" {{ $fase->estado == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                                            <option value="En Curso" {{ $fase->estado == 'En Curso' ? 'selected' : '' }}>En Curso</option>
                                            <option value="Completado" {{ $fase->estado == 'Completado' ? 'selected' : '' }}>Completado</option>
                                            <option value="Atrasado" {{ $fase->estado == 'Atrasado' ? 'selected' : '' }}>Atrasado</option>
                                        </select>
                                    </div>

                                    <div class="mb-4">
                                        <label class="block text-sm font-medium text-gray-700">
                                            Porcentaje de Avance (0-100)
                                        </label>
                                        <input type="number" name="progreso" min="0" max="100"
                                            value="{{ $fase->progreso }}" required
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                    </div>

                                    <div class="flex justify-end">
                                        <x-secondary-button x-on:click="$dispatch('close')">Cancelar</x-secondary-button>
                                        <button type="submit" class="ml-3 btn-industrial text-sm">
                                            Guardar Cambios
                                        </button>
                                    </div>

                                </form>
                            </x-modal>

                            @empty

                            <div class="text-center py-8 text-gray-500">
                                <p>No has definido fases para esta obra.</p>
                                <p class="text-sm">Divide tu proyecto en etapas (Cimentación, Muros, etc.).</p>
                            </div>

                            @endforelse

                        </div>
                    </div>

                    <x-modal name="crear-fase" focusable>
                        <form method="POST" action="{{ route('fases.store', $obra) }}" class="p-6">
                            @csrf

                            <h2 class="text-lg font-medium text-gray-900 mb-4">
                                Planificar Nueva Fase
                            </h2>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700">Nombre *</label>
                                <input type="text" name="nombre" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                                    placeholder="Ej: Cimentación">
                            </div>

                            <div class="grid grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Fecha Inicio *</label>
                                    <input type="date" name="fecha_inicio" required
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Fecha Fin *</label>
                                    <input type="date" name="fecha_fin" required
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700">Descripción (Opcional)</label>
                                <textarea name="descripcion" rows="3"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                                    placeholder="Descripción de la fase..."></textarea>
                            </div>

                            <div class="flex justify-end">
                                <x-secondary-button x-on:click="$dispatch('close')">Cancelar</x-secondary-button>
                                <button type="submit" class="ml-3 btn-industrial text-sm">Guardar Fase</button>
                            </div>

                        </form>
                    </x-modal>

                </div>
            </div>
            <div class="md:col-span-3 bg-white p-6 rounded-lg border border-gray-200 shadow-sm mt-6">

                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold text-oc-gray">
                        Documentación y Adjuntos
                    </h3>
                    <div x-data>
                        <button x-on:click.prevent="$dispatch('open-modal', 'subir-documento')"
                            class="btn-create-obra">
                            + Subir Archivo
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @forelse($documentos as $documento)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg border border-gray-200 hover:border-oc-rust transition-colors">
                        <div class="flex items-center">
                            <div class="p-2 bg-white rounded-md border border-gray-200 mr-3 text-gray-500">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-800 text-sm">{{ $documento->nombre }}</h4>
                                <p class="text-xs text-gray-500 uppercase">{{ $documento->tipo_archivo }} • {{ $documento->created_at->format('d/m/Y') }}</p>
                            </div>
                        </div>

                        <div class="flex items-center space-x-3">
                            <a href="{{ asset('storage/' . $documento->ruta_archivo) }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                Ver
                            </a>

                            <form action="{{ route('documentos.destroy', $documento->id) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700" onclick="return confirm('¿Borrar este archivo?');">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                    @empty
                    <div class="md:col-span-2 text-center py-8 text-gray-500">
                        <p>No hay documentos adjuntos (planos, contratos, fotos).</p>
                    </div>
                    @endforelse
                </div>

            </div>

            <x-modal name="subir-documento" focusable>
                <form method="POST" action="{{ route('documentos.store', $obra) }}" enctype="multipart/form-data" class="p-6">
                    @csrf

                    <h2 class="text-lg font-medium text-gray-900 mb-4">
                        Subir Documento
                    </h2>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Nombre del Archivo *</label>
                        <input type="text" name="nombre" required placeholder="Ej: Plano Estructural V1"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Seleccionar Archivo *</label>
                        <input type="file" name="archivo" required
                            accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
                            class="mt-1 block w-full text-sm text-gray-500
                                           file:mr-4 file:py-2 file:px-4
                                           file:rounded-full file:border-0
                                           file:text-sm file:font-semibold
                                           file:bg-blue-50 file:text-blue-700
                                           hover:file:bg-blue-100">
                        <p class="mt-1 text-xs text-gray-500">PDF, Imágenes o Word (Máx. 10MB)</p>
                    </div>

                    <div class="mt-6 flex justify-end">
                        <x-secondary-button x-on:click="$dispatch('close')">Cancelar</x-secondary-button>
                        <button type="submit" class="ml-3 btn-industrial text-sm">Subir</button>
                    </div>
                </form>
            </x-modal>
        </div>
    </div>

</x-app-layout>