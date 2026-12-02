<?php if ($resultado !== null): ?>
    <!-- Resultado de cada línea del archivo -->
    <h3>Resultado de la carga</h3>
    <table>
        <tr><th>Línea</th><th>Dato</th><th>Resultado</th><th>Detalle</th></tr>
        <?php foreach ($resultado as $r): ?>
            <tr>
                <td><?php echo $r['linea']; ?></td>
                <td><?php echo htmlspecialchars($r['dato']); ?></td>
                <td><span class="estado <?php echo $r['ok'] ? 'ok' : 'error'; ?>"><?php echo $r['ok'] ? 'Creado' : 'Error'; ?></span></td>
                <td><?php echo htmlspecialchars($r['detalle']); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
