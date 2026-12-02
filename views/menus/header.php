<?php
// Opciones del menú: acción => texto
$opciones = [
    'inicio'             => 'Inicio',
    'prestamo_solicitar' => 'Solicitar préstamo',
    'devolucion'         => 'Devolución',
    'prestamos'          => 'Préstamos',
    'multas'             => 'Multas',
    'equipos'            => 'Equipos',
    'usuarios'           => 'Usuarios',
    'fichas'             => 'Fichas',
];
// Opción marcada: la que diga la vista en $menu o la acción actual
$activo = $menu ?? ($_GET['action'] ?? 'inicio');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Préstamo de Equipos</title>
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
        <div class="usuario">
            <div><?php echo htmlspecialchars($_SESSION['usuario']['nombre']); ?><br><small>Aprendiz</small></div>
            <a class="salir" href="index.php?action=salir">Cerrar sesión</a>
        </div>
    </div>
    <nav class="menu">
        <?php foreach ($opciones as $accion => $texto): ?>
            <a href="index.php?action=<?php echo $accion; ?>" class="<?php echo ($accion === $activo) ? 'activo' : ''; ?>">
                <?php echo $texto; ?>
            </a>
        <?php endforeach; ?>
    </nav>
</header>
<main>
    <?php if (isset($_SESSION['mensaje'])): ?>
        <!-- Mensaje que dejó el controlador (ok o error) -->
        <div class="aviso <?php echo $_SESSION['mensaje'][0]; ?>">
            <?php echo htmlspecialchars($_SESSION['mensaje'][1]); ?>
        </div>
        <?php unset($_SESSION['mensaje']); ?>
    <?php endif; ?>
