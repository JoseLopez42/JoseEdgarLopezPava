<?php

// Hora de Colombia para todas las fechas
date_default_timezone_set('America/Bogota');

// ----- Reglas de las multas -----
define('VALOR_HORA_MULTA', 2000);     // Cada hora de retraso vale $2.000
define('DESCUENTO_FIN_SEMANA', 0.5);  // Sábado y domingo se cobra la mitad (50 %)

// ----- Hora límite para devolver -----
// El equipo se devuelve el mismo día a las 6:00 p. m.
// Si se pide después de esa hora, se devuelve al otro día a las 6:00 p. m.
define('HORA_LIMITE', 18);
