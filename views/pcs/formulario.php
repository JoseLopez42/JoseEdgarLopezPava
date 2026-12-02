<?php $menu = 'equipos'; require __DIR__ . '/../menus/header.php'; ?>

<div class="titulo">
    <div>
        <h1><?php echo $editando ? 'Editar equipo' : 'Nuevo equipo'; ?></h1>
        <p><?php echo $editando ? 'Actualice los datos del equipo' : 'El equipo se registra como Disponible'; ?></p>
    </div>
    <a class="btn sec" href="index.php?action=equipos">Volver</a>
</div>

<?php foreach ($errores as $error): ?>
    <div class="aviso error"><?php echo htmlspecialchars($error); ?></div>
<?php endforeach; ?>

<form class="tarjeta" method="POST" action="index.php?action=<?php echo $editando ? 'equipo_editar' : 'equipo_crear'; ?>">
    <div class="fila">
        <label>Serial:
            <!-- Al editar no se puede cambiar el serial porque es la llave primaria -->
            <input type="text" name="serial_pc" value="<?php echo htmlspecialchars($equipo['serial_pc'] ?? ''); ?>" required <?php echo $editando ? 'readonly' : ''; ?>>
        </label>
        <label>Tipo de equipo:
            <select name="id_tipo_pc" required>
                <option value="">Seleccione...</option>
                <?php foreach ($tipos as $tipo): ?>
                    <option value="<?php echo $tipo['id_tipo_pc']; ?>"
                        <?php echo ($tipo['id_tipo_pc'] == ($equipo['id_tipo_pc'] ?? 0)) ? 'selected' : ''; ?>>
                        <?php echo $tipo['nombre_tipo']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
    </div>
    <div class="fila">
        <label>Marca:
            <input type="text" name="marca_pc" value="<?php echo htmlspecialchars($equipo['marca_pc'] ?? ''); ?>" required>
        </label>
        <label>Modelo:
            <input type="text" name="model_pc" value="<?php echo htmlspecialchars($equipo['model_pc'] ?? ''); ?>" required>
        </label>
        <label>Ambiente:
            <select name="id_ambiente" required>
                <option value="">Seleccione...</option>
                <?php foreach ($ambientes as $ambiente): ?>
                    <option value="<?php echo $ambiente['id_ambiente']; ?>"
                        <?php echo ($ambiente['id_ambiente'] == ($equipo['id_ambiente'] ?? 0)) ? 'selected' : ''; ?>>
                        <?php echo $ambiente['nombre_ambiente']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
    </div>
    <div class="acciones">
        <button class="btn" type="submit">Guardar</button>
        <a class="btn sec" href="index.php?action=equipos">Cancelar</a>
    </div>
</form>

<?php require __DIR__ . '/../menus/footer.php'; ?>
