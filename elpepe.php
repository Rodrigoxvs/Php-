<body>
    <div>
        <form id="formulario" method="post">

            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre"><br><br>

            <label for="apellido">Apellido:</label>
            <input type="text" id="apellido" name="apellido"><br><br>

            <label for="email">Correo:</label>
            <input type="email" id="email" name="email"><br><br>

            <label for="password">Contraseña:</label>
            <input type="password" id="password" name="password"><br><br>

            <label for="monto">Monto:</label>
            <input type="number" id="monto" name="monto"><br><br>

            <input type="submit" value="Enviar datos">
            <!-- Submit es para botones / Value = mensajes el boton-->
        </form>
    </div>

<?php
if (empty($_POST['nombre']) || empty($_POST['apellido']) || empty($_POST['email']) || empty($_POST['password']) || empty($_POST['monto'])) {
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

    echo "<script>alert('Total a pagar: $total');</script>";
}
?>

<script src="../LABO/DATA/script2.js"></script>
</body>
</html>