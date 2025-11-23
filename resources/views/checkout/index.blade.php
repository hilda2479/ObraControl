<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Finalizar Compra') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <div class="md:col-span-2 bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Detalles de Pago</h3>
                    
                    <div class="flex space-x-4 mb-6">
                        <button class="flex-1 py-2 px-4 bg-blue-50 border border-blue-500 text-blue-700 rounded-md font-medium flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                            Tarjeta de Crédito
                        </button>
                        <button class="flex-1 py-2 px-4 bg-white border border-gray-300 text-gray-600 rounded-md font-medium hover:bg-gray-50 flex items-center justify-center">
                            PayPal
                        </button>
                    </div>

                    <form action="{{ route('checkout.procesar') }}" method="POST">
                        @csrf
                        <input type="hidden" name="plan" value="{{ $plan }}">

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nombre en la tarjeta</label>
                                <input type="text" name="nombre_tarjeta" required 
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" 
                                       placeholder="Como aparece en la tarjeta">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Número de tarjeta</label>
                                <input type="text" name="numero_tarjeta" required 
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" 
                                       placeholder="0000 0000 0000 0000">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Fecha de Exp.</label>
                                    <input type="text" required 
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" 
                                           placeholder="MM/AA">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">CVC</label>
                                    <input type="text" required 
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" 
                                           placeholder="123">
                                </div>
                            </div>
                        </div>

                        <div class="mt-6">
                            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg shadow transition duration-200">
                                Pagar ${{ $precio }} MXN
                            </button>
                            <p class="text-center text-xs text-gray-500 mt-4 flex justify-center items-center">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                Transacción segura encriptada SSL.
                            </p>
                        </div>
                    </form>
                </div>

                <div class="md:col-span-1">
                    <div class="bg-gray-50 p-6 rounded-lg border border-gray-200 sticky top-24">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Resumen del Pedido</h3>
                        
                        <div class="flex justify-between py-3 border-b border-gray-200">
                            <span class="text-gray-600">Plan {{ $nombrePlan }}</span>
                            <span class="font-medium text-gray-900">${{ $precio }}.00</span>
                        </div>
                        <div class="flex justify-between py-3 border-b border-gray-200">
                            <span class="text-gray-600">IVA (16%)</span>
                            <span class="font-medium text-gray-900">${{ number_format($precio * 0.16, 2) }}</span>
                        </div>
                        <div class="flex justify-between py-4">
                            <span class="text-xl font-bold text-gray-900">Total</span>
                            <span class="text-xl font-bold text-blue-600">${{ number_format($precio * 1.16, 2) }}</span>
                        </div>

                        <div class="mt-4 p-3 bg-blue-50 rounded text-sm text-blue-800 border border-blue-100">
                            <span class="font-bold">Garantía de 30 días.</span> Si no estás satisfecho con ObraControl, te devolvemos tu dinero sin preguntas.
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>