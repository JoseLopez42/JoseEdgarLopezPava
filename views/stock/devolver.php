<?php require __DIR__ . '/../menus/header.php'; ?>

<div class="titulo">
    <div><h1>Registrar devolución</h1><p>La fecha y hora se registran automáticamente. Solo se escriben observaciones si las hay.</p></div>
</div>

<?php if ($elegido): ?>
    <div class="fila">
        <div class="tarjeta">
            <h2>Préstamo #<?php echo $elegido['id_prestamo']; ?></h2>
            <p>Aprendiz: <b><?php echo htmlspecialchars($elegido['nombres_aprendiz']); ?></b> (<?php echo $elegido['documento']; ?>)</p>
            <p>Equipo: <b><?php echo $elegido['serial_pc']; ?></b> · <?php echo $elegido['nombre_tipo'] . ' ' . $elegido['marca_pc'] . ' ' . $elegido['model_pc']; ?></p>
            <p>Prestado: <?php echo date('d/m/Y h:i a', strtotime($elegido['fecha_solicitud'])); ?></p>
            <p>Fecha límite: <b><?php echo date('d/m/Y h:i a', strtotime($elegido['fecha_limite'])); ?></b></p>
        </div>

        <form class="tarjeta" method="POST" action="index.php?action=devolucion">
            <input type="hidden" name="id_prestamo" value="<?php echo $elegido['id_prestamo']; ?>">

            <label>Fecha y hora de devolución:
                <input type="text" value="<?php echo date('d/m/Y h:i a'); ?>" readonly>
                <small class="ayuda">Se registra automáticamente con la hora del sistema</small>
            </label>

            <label>Observaciones (opcional):
                <textarea name="observaciones" rows="3" placeholder="Ej.: el cargador tiene el cable pelado"></textarea>
            </label>

            <label style="flex-direction: row; align-items: center; gap: 8px">
                <input type="checkbox" name="mantenimiento" value="1"> El equipo llegó con daños (enviar a mantenimiento)
            </label>

            <?php if ($calculo['valor_total'] > 0): ?>
                <div class="aviso error">
                    Si se registra ahora: <?php echo $calculo['horas_normales'] + $calculo['horas_fin_semana']; ?> horas de retraso.
                    Multa de $<?php echo number_format($calculo['valor_total'], 0, ',', '.'); ?>
                </div>
            <?php else: ?>
                <div class="aviso ok">A tiempo: no genera multa.</div>
            <?php endif; ?>

            <div class="acciones">
                <button class="btn" type="submit">Registrar devolución</button>
                <a class="btn sec" href="index.php?action=devolucion">Cancelar</a>
            </div>
        </form>
    </div>
<?php endif; ?>

<h2>Equipos prestados</h2>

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
                <td><a class="btn sec peq" href="index.php?action=devolucion&id=<?php echo $p['id_prestamo']; ?>">Seleccionar</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/../menus/footer.php'; ?>
