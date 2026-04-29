<?php

if (!isset($_SESSION['admin'])) {
    header("Location: /devint_web/public/?url=admin/login");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Devint</title>
</head>
<body>

    <h1>Panel Administrador Devint 🚀</h1>

    <p>Bienvenido Admin: <strong><?php echo $_SESSION['admin']; ?></strong></p>

    <hr>

    <h2>Gestión</h2>

    <ul>
        <li><a href="/admin/producto">📦 Crear Producto</a></li>
        <li><a href="/admin/blog">📝 Crear Blog</a></li>
    </ul>

    <hr>

    <h2>Sistema</h2>

    <ul>
        <li><a href="/admin/logout">🔐 Cerrar sesión</a></li>
    </ul>

</body>
</html>