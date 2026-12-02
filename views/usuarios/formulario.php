<?php $menu = 'usuarios'; require __DIR__ . '/../menus/header.php'; ?>

<div class="titulo">
    <div>
        <h1><?php echo $editando ? 'Editar usuario' : 'Nuevo usuario'; ?></h1>
        <p><?php echo $editando ? 'Actualice los datos del aprendiz' : 'La contraseña inicial será el número de documento'; ?></p>
    </div>
    <a class="btn sec" href="index.php?action=usuarios">Volver</a>
</div>

<?php foreach ($errores as $error): ?>
    <div class="aviso error"><?php echo htmlspecialchars($error); ?></div>
<?php endforeach; ?>

<form class="tarjeta" method="POST" action="index.php?action=<?php echo $editando ? 'usuario_editar' : 'usuario_crear'; ?>">
    <div class="fila">
        <label>Documento:
            <!-- Al editar no se puede cambiar el documento porque es la llave primaria -->
            <input type="text" name="documento" value="<?php echo htmlspecialchars($usuario['documento'] ?? ''); ?>" required <?php echo $editando ? 'readonly' : ''; ?>>
        </label>
        <label>Nombres completos:
            <input type="text" name="nombres_aprendiz" value="<?php echo htmlspecialchars($usuario['nombres_aprendiz'] ?? ''); ?>" required>
        </label>
    </div>
    <div class="fila">
        <label>Correo:
            <input type="email" name="correo_apre" value="<?php echo htmlspecialchars($usuario['correo_apre'] ?? ''); ?>" required>
        </label>
        <label>Teléfono:
            <input type="text" name="tel_apre" value="<?php echo htmlspecialchars($usuario['tel_apre'] ?? ''); ?>" required>
        </label>
    </div>
    <div class="fila">
        <label>Ficha:
            <select name="ficha" required>
                <option value="">Seleccione...</option>
                <?php foreach ($fichas as $ficha): ?>
                    <option value="<?php echo $ficha['ficha_forma']; ?>"
                        <?php echo ($ficha['ficha_forma'] == ($usuario['ficha'] ?? '')) ? 'selected' : ''; ?>>
                        <?php echo $ficha['ficha_forma'] . ' - ' . htmlspecialchars($ficha['nom_forma']) . ' (' . $ficha['jornada_forma'] . ')'; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Estado:
            <select name="estado_apre">
                <option value="Activo">Activo</option>
                <option value="Inactivo" <?php echo (($usuario['estado_apre'] ?? '') === 'Inactivo') ? 'selected' : ''; ?>>Inactivo</option>
            </select>
        </label>
    </div>
    <div class="acciones">
        <button class="btn" type="submit">Guardar</button>
        <a class="btn sec" href="index.php?action=usuarios">Cancelar</a>
    </div>
</form>

<?php require __DIR__ . '/../menus/footer.php'; ?>
