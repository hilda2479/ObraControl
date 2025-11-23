<!DOCTYPE html>
<html>
<head>
    <title>Desvinculación de Obra</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333;">
    <h2>Hola, {{ $colaborador->nombre_completo }}</h2>
    
    <p>Te informamos que has sido desvinculado del proyecto: <strong>{{ $obra->nombre }}</strong>.</p>
    
    <p>Si crees que esto es un error, por favor comunícate con el administrador de la obra.</p>
    
    <hr>
    <p style="font-size: 12px; color: #777;">Este es un mensaje automático de ObraControlV2.</p>
</body>
</html>