<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Planes y Precios') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('warning'))
            <div class="mb-8 p-4 rounded shadow-md border-l-4" style="background-color: #ffedd5; border-color: #f97316; color: #c2410c;" role="alert">
                <p class="font-bold text-lg">¡Límite alcanzado!</p>
                <p>{{ session('warning') }}</p>
            </div>
            @endif

            <div class="text-center mb-12">
                <br></br>
                <h1 class="text-3xl font-bold text-gray-900 mb-4">Elige el plan perfecto para tus proyectos</h1>
                <p class="text-lg text-gray-600">Desbloquea todo el potencial de ObraControl y lleva tu gestión al siguiente nivel.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8 flex flex-col relative transition-all duration-300 hover:shadow-2xl hover:-translate-y-2 cursor-pointer group">
                    <div class="mb-6">
                        <h3 class="text-2xl font-bold text-gray-900 group-hover:text-oc-rust transition-colors">Gratuito</h3>
                        <p class="text-gray-500 mt-2">Ideal para empezar a probar el sistema.</p>
                    </div>
                    <div class="mb-6">
                        <span class="text-4xl font-extrabold text-gray-900">$0</span>
                        <span class="text-gray-500 font-medium">/mes</span>
                    </div>
                    <ul class="mb-8 space-y-4 text-gray-600 flex-1">
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Máximo 3 Obras
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Gestión de Colaboradores (Básico)
                        </li>
                        <li class="flex items-center text-gray-400 line-through">
                            <svg class="w-5 h-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            Soporte Prioritario
                        </li>
                    </ul>
                    <button disabled class="w-full bg-gray-100 text-gray-400 font-bold py-3 px-4 rounded-xl cursor-not-allowed border border-gray-200">
                        Tu plan actual
                    </button>
                </div>

                <div class="bg-white rounded-2xl shadow-xl border-2 border-blue-600 p-8 flex flex-col relative transform md:-mt-4 z-10 transition-all duration-300 hover:scale-105 hover:shadow-2xl cursor-pointer">
                    <div class="absolute top-0 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-blue-600 text-white text-sm font-bold px-4 py-1 rounded-full uppercase tracking-wider shadow-lg">
                        Más Vendido
                    </div>
                    <div class="mb-6">
                        <h3 class="text-2xl font-bold text-gray-900">Profesional</h3>
                        <p class="text-gray-500 mt-2">Para contratistas y gestores activos.</p>
                    </div>
                    <div class="mb-6">
                        <span class="text-4xl font-extrabold text-gray-900">$299</span>
                        <span class="text-gray-500 font-medium">/mes</span>
                    </div>
                    <ul class="mb-8 space-y-4 text-gray-600 flex-1">
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="font-bold">Gestiona hasta 10 obras</span>
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Colaboradores Ilimitados
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Soporte Prioritario por Email
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Exportación de Reportes PDF
                        </li>
                    </ul>
                    <br></br>
                    <a href="{{ route('checkout.index', ['plan' => 'pro']) }}"
                        class="block text-center w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-xl transition duration-200 shadow-lg hover:shadow-xl">
                        Elegir Plan Pro
                    </a>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8 flex flex-col relative transition-all duration-300 hover:shadow-2xl hover:-translate-y-2 cursor-pointer group">
                    <div class="mb-6">
                        <h3 class="text-2xl font-bold text-gray-900 group-hover:text-purple-600 transition-colors">Empresarial</h3>
                        <p class="text-gray-500 mt-2">Para grandes constructoras y equipos.</p>
                    </div>
                    <div class="mb-6">
                        <span class="text-4xl font-extrabold text-gray-900">$599</span>
                        <span class="text-gray-500 font-medium">/mes</span>
                    </div>
                    <ul class="mb-8 space-y-4 text-gray-600 flex-1">
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-purple-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Todo lo del plan Pro
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-purple-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            API de Integración
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-purple-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Gerente de Cuenta Dedicado
                        </li>
                    </ul>
                    <a href="#" class="block text-center w-full bg-gray-800 hover:bg-gray-900 text-white font-bold py-3 px-4 rounded-xl transition duration-200 shadow-lg hover:shadow-xl">
                        Elegir Plan Empresarial
                        (¡Actualización pronto!)
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>