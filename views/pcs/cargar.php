<?php $menu = 'equipos'; require __DIR__ . '/../menus/header.php'; ?>

<div class="titulo">
    <div><h1>Cargar equipos desde CSV</h1><p>Los tipos y ambientes nuevos se crean solos. Todos quedan Disponibles.</p></div>
    <div class="acciones">
        <a class="btn sec" href="otros/plantillas/equipos.csv" download>Descargar plantilla</a>
        <a class="btn sec" href="index.php?action=equipos">Volver</a>
    </div>
</div>

<form class="zona-csv" method="POST" action="index.php?action=equipos_cargar" enctype="multipart/form-data">
    <b>Seleccione el archivo .csv o .txt</b>
    <input type="file" name="archivo" accept=".csv,.txt" required>
    <span>Columnas: <code>serial_pc, tipo_pc, marca_pc, model_pc, ambiente</code></span>
    <button class="btn" type="submit">Cargar archivo</button>
</form>

<?php require __DIR__ . '/../menus/resultado_csv.php'; ?>

<?php require __DIR__ . '/../menus/footer.php'; ?>
