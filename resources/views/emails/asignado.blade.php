<!DOCTYPE html>
<html>
<head>
    <title>Asignación de Obra</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333;">
    <h2>Hola, {{ $colaborador->nombre_completo }}</h2>
    
    <p>Te informamos que has sido asignado al proyecto: <strong>{{ $obra->nombre }}</strong>.</p>
    
    <p><strong>Detalles del proyecto:</strong></p>
    <ul>
        <li>Cliente: {{ $obra->cliente }}</li>
        <li>Ubicación: {{ $obra->ubicacion ?? 'No especificada' }}</li>
        <li>Fecha de Inicio: {{ \Carbon\Carbon::parse($obra->fecha_inicio)->format('d/m/Y') }}</li>
    </ul>

    <p>Por favor, ponte en contacto con el administrador para más detalles.</p>
    
    <hr>
    <p style="font-size: 12px; color: #777;">Este es un mensaje automático de ObraControlV2.</p>
</body>
</html>