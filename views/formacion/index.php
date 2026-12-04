<?php require __DIR__ . '/../menus/header.php'; ?>

<div class="titulo">
    <div><h1>Fichas de formación</h1><p>Se cargan por CSV antes de cargar los usuarios</p></div>
    <a class="btn sec" href="otros/plantillas/formacion.csv" download>Descargar plantilla</a>
</div>

<form class="zona-csv" method="POST" action="index.php?action=fichas" enctype="multipart/form-data">
    <b>Seleccione el archivo .csv o .txt</b>
    <input type="file" name="archivo" accept=".csv,.txt" required>
    <span>Columnas: <code>ficha_forma, nom_forma, nivel_forma, jornada_forma, ambiente</code></span>
    <button class="btn" type="submit">Cargar archivo</button>
</form>

<?php require __DIR__ . '/../menus/resultado_csv.php'; ?>

<h2>Fichas registradas</h2>
<table>
    <tr><th>Ficha</th><th>Formación</th><th>Nivel</th><th>Jornada</th><th>Ambiente</th></tr>
    <?php foreach ($fichas as $ficha): ?>
        <tr>
            <td><?php echo $ficha['ficha_forma']; ?></td>
            <td><?php echo htmlspecialchars($ficha['nom_forma']); ?></td>
            <td><?php echo $ficha['nombre_nivel']; ?></td>
            <td><?php echo $ficha['jornada_forma']; ?></td>
            <td><?php echo $ficha['nombre_ambiente']; ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<?php require __DIR__ . '/../menus/footer.php'; ?>
