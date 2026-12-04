<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión - Préstamo de Equipos</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<header>
    <div class="barra">
        <div class="marca">
            <div class="logo">CT</div>
            <div><b>Préstamo de Equipos</b><small>Centro de Teletrabajo Barrial</small></div>
        </div>
    </div>
</header>

<div class="login">
    <form class="tarjeta" method="POST" action="index.php?action=login">
        <h1>Iniciar sesión</h1>

        <?php if ($error !== ''): ?>
            <div class="aviso error"><?php echo $error; ?></div>
        <?php endif; ?>

        <label>Correo:
            <input type="email" name="correo" required>
        </label>

        <label>Contraseña:
            <input type="password" name="contrasena" required>
            <small class="ayuda">La contraseña inicial es su número de documento.</small>
        </label>

        <button class="btn" type="submit">Ingresar</button>

        <!-- Credenciales de prueba para la presentación -->
        <div class="aviso info">
            <b>Credenciales para que no se olviden:</b><br>
            correo: jose@gmail.com<br>
            contraseña: 1065581109
        </div>
    </form>
</div>

<footer>
    <span>Centro de Teletrabajo Barrial · Sistema de Préstamo de Equipos</span>
    <span>© <?php echo date('Y'); ?> · Versión 1.0</span>
</footer>
</body>
</html>