<?php require __DIR__ . '/../menus/header.php'; ?>

<div class="titulo">
    <div><h1>Solicitar préstamo</h1><p>Se pide un tipo de equipo y el sistema aprueba o niega automáticamente</p></div>
    <a class="btn sec" href="index.php?action=prestamos">Ver préstamos</a>
</div>

<form class="tarjeta" method="POST" action="index.php?action=prestamo_solicitar">
    <h2>1. Aprendiz</h2>
    <label style="max-width: 360px">Documento del aprendiz:
        <!-- Por defecto el documento del que inició sesión -->
        <input type="text" name="documento" value="<?php echo $_SESSION['usuario']['documento']; ?>" required>
    </label>

    <h2>2. Tipo de equipo</h2>
    <div class="tipos">
        <?php foreach ($tipos as $i => $tipo): ?>
            <label class="tipo">
                <input type="radio" name="id_tipo_pc" value="<?php echo $tipo['id_tipo_pc']; ?>" <?php echo $i === 0 ? 'checked' : ''; ?>>
                <span>
                    <b><?php echo $tipo['nombre_tipo']; ?></b>
                    <?php echo $tipo['disponibles']; ?> disponibles
                </span>
            </label>
        <?php endforeach; ?>
    </div>

    <div class="aviso info">
        El sistema revisa que el aprendiz esté activo, sin multas pendientes y sin otro equipo prestado.
        Si todo está bien, asigna el equipo que lleva más tiempo disponible. En los dos casos envía un correo al aprendiz.
    </div>

    <div class="acciones">
        <button class="btn" type="submit">Solicitar préstamo</button>
        <a class="btn sec" href="index.php?action=inicio">Cancelar</a>
    </div>
</form>

<?php require __DIR__ . '/../menus/footer.php'; ?>
