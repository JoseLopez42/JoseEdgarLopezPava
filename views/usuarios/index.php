<?php require __DIR__ . '/../menus/header.php'; ?>

<div class="titulo">
    <div><h1>Usuarios</h1><p>Aprendices registrados</p></div>
    <div class="acciones">
        <a class="btn sec" href="index.php?action=usuarios_cargar">Cargar CSV</a>
        <a class="btn" href="index.php?action=usuario_crear">+ Nuevo usuario</a>
    </div>
</div>

<?php if (count($usuarios) === 0): ?>
    <p>No hay usuarios registrados todavía.</p>
<?php else: ?>
    <table>
        <tr>
            <th>Documento</th><th>Nombre</th><th>Correo</th><th>Teléfono</th>
            <th>Ficha</th><th>Jornada</th><th>Estado</th><th>Acciones</th>
        </tr>
        <?php foreach ($usuarios as $usuario): ?>
            <tr>
                <td><?php echo $usuario['documento']; ?></td>
                <td><?php echo htmlspecialchars($usuario['nombres_aprendiz']); ?></td>
                <td><?php echo htmlspecialchars($usuario['correo_apre']); ?></td>
                <td><?php echo $usuario['tel_apre']; ?></td>
                <!-- La ficha y la jornada vienen del JOIN con formacion -->
                <td><?php echo $usuario['ficha']; ?></td>
                <td><?php echo $usuario['jornada_forma']; ?></td>
                <td><span class="estado <?php echo $usuario['estado_apre'] === 'Activo' ? 'ok' : 'gris'; ?>"><?php echo $usuario['estado_apre']; ?></span></td>
                <td>
                    <a class="btn sec peq" href="index.php?action=usuario_editar&documento=<?php echo $usuario['documento']; ?>">Editar</a>
                    <a class="btn peligro peq" href="index.php?action=usuario_eliminar&documento=<?php echo $usuario['documento']; ?>"
                       onclick="return confirmarAccion('¿Seguro que quiere eliminar este usuario?');">Eliminar</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/../menus/footer.php'; ?>
