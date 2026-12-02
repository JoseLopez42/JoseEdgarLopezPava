<?php require __DIR__ . '/../menus/header.php'; ?>

<div class="titulo">
    <div><h1>Préstamos</h1><p>Todas las solicitudes: aprobadas, negadas y devueltas</p></div>
    <a class="btn" href="index.php?action=prestamo_solicitar">+ Solicitar préstamo</a>
</div>

<?php if (count($prestamos) === 0): ?>
    <p>No hay préstamos registrados todavía.</p>
<?php else: ?>
    <table>
        <tr>
            <th>#</th><th>Aprendiz</th><th>Tipo</th><th>Equipo</th><th>Solicitado</th>
            <th>Fecha límite</th><th>Devuelto</th><th>Estado</th><th>Detalle</th>
        </tr>
        <?php foreach ($prestamos as $p): ?>
            <?php
            $clase = 'info';
            if ($p['estado_prestamo'] === 'Negado') $clase = 'error';
            if ($p['estado_prestamo'] === 'Devuelto') $clase = 'ok';
            ?>
            <tr>
                <td>#<?php echo $p['id_prestamo']; ?></td>
                <td><?php echo htmlspecialchars($p['nombres_aprendiz']); ?><br><small class="ayuda"><?php echo $p['documento']; ?></small></td>
                <td><?php echo $p['nombre_tipo']; ?></td>
                <td><?php echo $p['serial_pc'] ?? '—'; ?></td>
                <td><?php echo date('d/m/Y h:i a', strtotime($p['fecha_solicitud'])); ?></td>
                <td><?php echo $p['fecha_limite'] ? date('d/m/Y h:i a', strtotime($p['fecha_limite'])) : '—'; ?></td>
                <td><?php echo $p['fecha_devolucion'] ? date('d/m/Y h:i a', strtotime($p['fecha_devolucion'])) : '—'; ?></td>
                <td><span class="estado <?php echo $clase; ?>"><?php echo $p['estado_prestamo']; ?></span></td>
                <td>
                    <?php if ($p['estado_prestamo'] === 'Negado'): ?>
                        <?php echo $p['motivo']; ?>
                    <?php elseif ($p['estado_prestamo'] === 'Aprobado'): ?>
                        <a class="btn sec peq" href="index.php?action=devolucion&id=<?php echo $p['id_prestamo']; ?>">Devolver</a>
                    <?php elseif ($p['valor_total']): ?>
                        Multa $<?php echo number_format($p['valor_total'], 0, ',', '.'); ?> (<?php echo $p['estado_multa']; ?>)
                    <?php else: ?>
                        <?php echo $p['observaciones'] ? htmlspecialchars($p['observaciones']) : 'Sin novedad'; ?>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/../menus/footer.php'; ?>
