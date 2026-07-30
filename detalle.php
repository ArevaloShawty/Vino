<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle del Vino - Tienda de Vinos</title>
</head>
<body>
    <header>
        <h1>Detalle del Producto</h1>
        <nav>
            <ul>
                <li><a href="index.php">Volver al Catálogo</a></li>
                <li><a href="carrito.php">Ver Carrito</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <article>
            <!-- Aquí irá la información detallada del vino -->
            <h2>Nombre del Vino</h2>
            <!-- Imagen del producto -->
            <p>Precio: $0.00</p>
            <p>Descripción completa del vino, bodega, año, etc.</p>
            
            <form action="carrito.php" method="POST">
                <label for="cantidad">Cantidad:</label>
                <input type="number" id="cantidad" name="cantidad" value="1" min="1">
                <button type="submit">Agregar al Carrito</button>
            </form>
        </article>
    </main>

    <footer>
        <p>&copy; 2026 Tienda de Vinos.</p>
    </footer>
</body>
</html>
