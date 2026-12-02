<?php require __DIR__ . '/../menus/header.php'; ?>

<div class="titulo">
    <div><h1>Equipos</h1><p>Inventario del centro</p></div>
    <div class="acciones">
        <a class="btn sec" href="index.php?action=equipos_cargar">Cargar CSV</a>
        <a class="btn" href="index.php?action=equipo_crear">+ Nuevo equipo</a>
    </div>
</div>

<div class="indicadores">
    <div class="indicador"><span>Disponibles</span><b><?php echo $disponibles; ?></b></div>
    <div class="indicador"><span>Prestados</span><b><?php echo $prestados; ?></b></div>
    <div class="indicador"><span>En mantenimiento</span><b><?php echo $mantenimiento; ?></b></div>
</div>

<?php if (count($equipos) === 0): ?>
    <p>No hay equipos registrados todavía.</p>
<?php else: ?>
    <table>
        <tr>
            <th>Serial</th><th>Tipo</th><th>Marca</th><th>Modelo</th><th>Ambiente</th>
            <th>Estado</th><th>Disponible desde</th><th>Acciones</th>
        </tr>
        <?php foreach ($equipos as $equipo): ?>
            <?php
            // Color del estado
            $clase = 'ok';
            if ($equipo['estado_pc'] === 'Prestado') $clase = 'info';
            if ($equipo['estado_pc'] === 'Mantenimiento') $clase = 'alerta';
            ?>
            <tr>
                <td><b><?php echo htmlspecialchars($equipo['serial_pc']); ?></b></td>
                <td><?php echo $equipo['nombre_tipo']; ?></td>
                <td><?php echo htmlspecialchars($equipo['marca_pc']); ?></td>
                <td><?php echo htmlspecialchars($equipo['model_pc']); ?></td>
                <td><?php echo $equipo['nombre_ambiente']; ?></td>
                <td><span class="estado <?php echo $clase; ?>"><?php echo $equipo['estado_pc']; ?></span></td>
                <td><?php echo $equipo['estado_pc'] === 'Disponible' ? date('d/m/Y h:i a', strtotime($equipo['disponible_desde'])) : '—'; ?></td>
                <td>
                    <a class="btn sec peq" href="index.php?action=equipo_editar&serial=<?php echo urlencode($equipo['serial_pc']); ?>">Editar</a>

                    <?php if ($equipo['estado_pc'] === 'Disponible'): ?>
                        <a class="btn sec peq" href="index.php?action=equipo_estado&serial=<?php echo urlencode($equipo['serial_pc']); ?>&estado=Mantenimiento">A mantenimiento</a>
                    <?php elseif ($equipo['estado_pc'] === 'Mantenimiento'): ?>
                        <a class="btn sec peq" href="index.php?action=equipo_estado&serial=<?php echo urlencode($equipo['serial_pc']); ?>&estado=Disponible">Habilitar</a>
                    <?php endif; ?>

                    <?php if ($equipo['estado_pc'] !== 'Prestado'): ?>
                        <a class="btn peligro peq" href="index.php?action=equipo_eliminar&serial=<?php echo urlencode($equipo['serial_pc']); ?>"
                           onclick="return confirmarAccion('¿Seguro que quiere eliminar este equipo?');">Eliminar</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/../menus/footer.php'; ?>
