<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CheckoutController extends Controller
{

    public function index($plan)
    {
        $precios = [
            'pro' => 299,
            'empresarial' => 599
        ];

        // Si el plan no existe, por defecto usamos 'pro'
        $precio = $precios[$plan] ?? 299;
        $nombrePlan = ucfirst($plan); // Convierte "pro" en "Pro"

        return view('checkout.index', compact('plan', 'precio', 'nombrePlan'));
    }

    public function procesar(Request $request)
    {
        // Aquí normalmente hablaríamos con Stripe. Como es simulación, solo validamos que haya llenado algo.
        
        $request->validate([
            'nombre_tarjeta' => 'required|string',
            'numero_tarjeta' => 'required',
        ]);

        // Simulamos un pequeño retraso para que parezca real
        sleep(1);
        return redirect()->route('dashboard')->with('success', '¡Pago procesado con éxito! Tu plan ha sido actualizado.');
    }
}