<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administración</title>
</head>
<body>
    <h2>Agregar nuevo enlace</h2>
    <p><a href="logout.php">Cerrar sesión</a></p>
    <form action="add_link.php" method="post">
        <label>Sección:
            <input type="text" name="section" required>
        </label><br>
        <label>Nombre:
            <input type="text" name="name" required>
        </label><br>
        <label>URL:
            <input type="url" name="url" required>
        </label><br><br>
        <button type="submit">Agregar</button>
    </form>
</body>
</html>
