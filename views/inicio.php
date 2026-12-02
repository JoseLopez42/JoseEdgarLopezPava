<?php require __DIR__ . '/menus/header.php'; ?>

<div class="titulo">
    <div>
        <h1>Bienvenido(a), <?php echo htmlspecialchars($_SESSION['usuario']['nombre']); ?></h1>
        <p>Resumen del préstamo de equipos</p>
    </div>
    <a class="btn" href="index.php?action=prestamo_solicitar">+ Solicitar préstamo</a>
</div>

<div class="indicadores">
    <div class="indicador"><span>Equipos disponibles</span><b><?php echo $disponibles; ?></b></div>
    <div class="indicador"><span>Equipos prestados</span><b><?php echo $prestados; ?></b></div>
    <div class="indicador"><span>En mantenimiento</span><b><?php echo $mantenimiento; ?></b></div>
    <div class="indicador"><span>Multas por cobrar</span><b>$<?php echo number_format($totalMultas, 0, ',', '.'); ?></b></div>
</div>

<h2>Préstamos vigentes</h2>

<?php if (count($activos) === 0): ?>
    <p>No hay equipos prestados en este momento.</p>
<?php else: ?>
    <table>
        <tr><th>#</th><th>Aprendiz</th><th>Equipo</th><th>Prestado</th><th>Fecha límite</th><th>Estado</th><th></th></tr>
        <?php foreach ($activos as $p): ?>
            <?php $vencido = strtotime($p['fecha_limite']) < time(); ?>
            <tr>
                <td>#<?php echo $p['id_prestamo']; ?></td>
                <td><?php echo htmlspecialchars($p['nombres_aprendiz']); ?></td>
                <td><?php echo $p['serial_pc'] . ' · ' . $p['nombre_tipo']; ?></td>
                <td><?php echo date('d/m/Y h:i a', strtotime($p['fecha_solicitud'])); ?></td>
                <td><?php echo date('d/m/Y h:i a', strtotime($p['fecha_limite'])); ?></td>
                <td><span class="estado <?php echo $vencido ? 'error' : 'ok'; ?>"><?php echo $vencido ? 'Vencido' : 'A tiempo'; ?></span></td>
                <td><a class="btn sec peq" href="index.php?action=devolucion&id=<?php echo $p['id_prestamo']; ?>">Devolver</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/menus/footer.php'; ?>
