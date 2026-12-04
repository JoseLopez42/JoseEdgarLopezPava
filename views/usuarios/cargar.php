<?php $menu = 'usuarios'; require __DIR__ . '/../menus/header.php'; ?>

<div class="titulo">
    <div><h1>Cargar usuarios desde CSV</h1><p>La ficha de cada usuario debe existir antes (menú Fichas)</p></div>
    <div class="acciones">
        <a class="btn sec" href="otros/plantillas/usuarios.csv" download>Descargar plantilla</a>
        <a class="btn sec" href="index.php?action=usuarios">Volver</a>
    </div>
</div>

<form class="zona-csv" method="POST" action="index.php?action=usuarios_cargar" enctype="multipart/form-data">
    <b>Seleccione el archivo .csv o .txt</b>
    <input type="file" name="archivo" accept=".csv,.txt" required>
    <span>Columnas: <code>documento, nombres_aprendiz, correo_apre, tel_apre, ficha</code> · separadas por coma o punto y coma</span>
    <button class="btn" type="submit">Cargar archivo</button>
</form>

<?php require __DIR__ . '/../menus/resultado_csv.php'; ?>

<?php require __DIR__ . '/../menus/footer.php'; ?>
