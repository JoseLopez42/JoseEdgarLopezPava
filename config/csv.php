<?php

/*
 * Lee un archivo plano (.csv o .txt) y devuelve sus filas.
 * - La primera fila tiene los nombres de las columnas.
 * - Acepta separador coma (,) o punto y coma (;) porque Excel en español guarda con ;
 * - Cada fila queda como arreglo: $fila['documento'], $fila['correo_apre'], ...
 */
function leerCsv($rutaArchivo)
{
    $filas = [];
    $archivo = fopen($rutaArchivo, 'r');

    // Leemos la primera línea para saber el separador
    $primeraLinea = fgets($archivo);
    $separador = (substr_count($primeraLinea, ';') > substr_count($primeraLinea, ',')) ? ';' : ',';

    // Quitamos el BOM que a veces pone Excel al inicio del archivo
    $primeraLinea = str_replace("\xEF\xBB\xBF", '', $primeraLinea);
    $columnas = str_getcsv(trim($primeraLinea), $separador);
    $columnas = array_map('trim', array_map('strtolower', $columnas));

    $numeroLinea = 1;
    while (($datos = fgetcsv($archivo, 1000, $separador)) !== false) {
        $numeroLinea++;

        // Saltamos las líneas vacías
        if (count($datos) === 1 && trim($datos[0]) === '') {
            continue;
        }

        $fila = ['linea' => $numeroLinea];
        foreach ($columnas as $i => $columna) {
            $valor = trim($datos[$i] ?? '');
            // Si el archivo viene en ANSI (tildes raras), lo pasamos a UTF-8
            if (!mb_check_encoding($valor, 'UTF-8')) {
                $valor = mb_convert_encoding($valor, 'UTF-8', 'Windows-1252');
            }
            $fila[$columna] = $valor;
        }
        $filas[] = $fila;
    }

    fclose($archivo);
    return ['columnas' => $columnas, 'filas' => $filas];
}

// Revisa que el archivo subido sea .csv o .txt
function archivoValido($archivo)
{
    if (!isset($archivo) || $archivo['error'] !== UPLOAD_ERR_OK) {
        return false;
    }
    $extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));

    return $extension === 'csv' || $extension === 'txt';
}
