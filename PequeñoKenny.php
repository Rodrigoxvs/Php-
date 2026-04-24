<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title> 
    <link rel="stylesheet" href="style.css">
</head>
<body>

<form id="formulario" method="post">
    <ul>
        <li>
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre">
        </li>

        <li>
            <label for="apellido">Apellido:</label>
            <input type="text" id="apellido" name="apellido">
        </li>

        <li>
            <label for="email">Correo:</label>
            <input type="email" id="email" name="email">
        </li>

        <li>
            <label for="password">Contraseña:</label>
            <input type="password" id="password" name="password">
        </li>

        <li>
            <label for="monto">Monto:</label>
            <input type="number" id="monto" name="monto">
        </li>

        <li>
            <button type="submit">Enviar Registro</button>
        </li>
    </ul>

<?php
if (
    empty($_POST['nombre']) || 
    empty($_POST['apellido']) || 
    empty($_POST['email']) || 
    empty($_POST['password']) ||
    empty($_POST['monto'])
) {
    echo "<script>alert('Por favor, complete todos los campos');</script>";
} else {

    $monto = floatval($_POST['monto']);
    $descuento = 0;

    if ($monto > 30 && $monto <= 80) {
        $descuento = 0.10;
    } elseif ($monto > 80 && $monto < 200) {
        $descuento = 0.25;
    } elseif ($monto > 300 && $monto < 500) {
        $descuento = 0.42;
    }

    $total = $monto - ($monto * $descuento);

    echo "<script>
        alert('Bienvenido {$_POST['nombre']} {$_POST['apellido']}
        \\nMonto: $monto
        \\nDescuento: " . ($descuento * 100) . "%
        \\nTotal: $total');
    </script>";
}
?>
</form>

<script src="script.js"></script>

</body>
</html>