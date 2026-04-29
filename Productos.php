<?php
$mostrar = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $precio = $_POST["precio"];
    $cantidad = $_POST["cantidad"];
    $mostrar = true;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Productos</title>
    <link rel="stylesheet" href="productos.css">
</head>
<body>

<div class="contenedor">

    <h1>📦 Registrar Producto</h1>

    <form method="POST" class="formulario">
        <input type="text" name="nombre" placeholder="Nombre del producto" required>
        <input type="number" name="precio" placeholder="Precio" required>
        <input type="number" name="cantidad" placeholder="Cantidad" required>
        <button type="submit">Agregar</button>
    </form>

    <?php if ($mostrar): ?>
        <div class="resultado">
            <h3>📇 Producto agregado</h3>
            <p><strong>Nombre:</strong> <?php echo $nombre; ?></p>
            <p><strong>Precio:</strong> <?php echo $precio; ?></p>
            <p><strong>Cantidad:</strong> <?php echo $cantidad; ?></p>
        </div>
    <?php endif; ?>

</div>

</body>
</html>