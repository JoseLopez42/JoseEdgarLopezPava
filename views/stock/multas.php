<?php require __DIR__ . '/../menus/header.php'; ?>

<div class="titulo">
    <div>
        <h1>Multas</h1>
        <p>$<?php echo number_format(VALOR_HORA_MULTA, 0, ',', '.'); ?> por hora de retraso · 50 % de descuento en horas de sábado y domingo · La fracción cuenta como hora completa</p>
    </div>
</div>

<div class="indicadores">
    <div class="indicador"><span>Pendiente por cobrar</span><b>$<?php echo number_format($totalMultas, 0, ',', '.'); ?></b></div>
</div>

<?php if (count($multas) === 0): ?>
    <p>No hay multas registradas.</p>
<?php else: ?>
    <table>
        <tr>
            <th>Aprendiz</th><th>Préstamo</th><th>Fecha límite</th><th>Devuelto</th>
            <th>Horas normales</th><th>Horas fin de semana</th><th>Valor</th><th>Estado</th><th></th>
        </tr>
        <?php foreach ($multas as $m): ?>
            <tr>
                <td><?php echo htmlspecialchars($m['nombres_aprendiz']); ?></td>
                <td>#<?php echo $m['id_prestamo'] . ' · ' . $m['serial_pc']; ?></td>
                <td><?php echo date('d/m/Y h:i a', strtotime($m['fecha_limite'])); ?></td>
                <td><?php echo date('d/m/Y h:i a', strtotime($m['fecha_devolucion'])); ?></td>
                <td><?php echo $m['horas_normales']; ?></td>
                <td><?php echo $m['horas_fin_semana']; ?></td>
                <td><b>$<?php echo number_format($m['valor_total'], 0, ',', '.'); ?></b></td>
                <td><span class="estado <?php echo $m['estado_multa'] === 'Pendiente' ? 'alerta' : 'ok'; ?>"><?php echo $m['estado_multa']; ?></span></td>
                <td>
                    <?php if ($m['estado_multa'] === 'Pendiente'): ?>
                        <a class="btn sec peq" href="index.php?action=multa_pagar&id=<?php echo $m['id_multa']; ?>"
                           onclick="return confirmarAccion('¿Confirmar el pago de esta multa?');">Marcar pagada</a>
                    <?php else: ?>
                        <small class="ayuda">Pagada <?php echo date('d/m/Y', strtotime($m['fecha_pago'])); ?></small>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/../menus/footer.php'; ?>
