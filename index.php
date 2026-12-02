<?php

session_start();

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/csv.php';
require_once __DIR__ . '/config/correo.php';
require_once __DIR__ . '/models/Usuario.php';
require_once __DIR__ . '/models/Formacion.php';
require_once __DIR__ . '/models/Equipo.php';
require_once __DIR__ . '/models/Prestamo.php';
require_once __DIR__ . '/models/Multa.php';
require_once __DIR__ . '/controllers/UsuarioController.php';
require_once __DIR__ . '/controllers/EquipoController.php';
require_once __DIR__ . '/controllers/PrestamoController.php';

$database = new Database();
$pdo = $database->conectar();

// Modelos (cada uno recibe la conexión)
$usuarioModel = new Usuario($pdo);
$formacionModel = new Formacion($pdo);
$equipoModel = new Equipo($pdo);
$prestamoModel = new Prestamo($pdo);
$multaModel = new Multa($pdo);

// Controladores (cada uno recibe los modelos que necesita)
$usuarioController = new UsuarioController($usuarioModel, $formacionModel);
$equipoController = new EquipoController($equipoModel);
$prestamoController = new PrestamoController($pdo, $prestamoModel, $equipoModel, $usuarioModel, $multaModel);

$action = $_GET['action'] ?? 'inicio';

// Si no ha iniciado sesión, solo puede ver el login
if (!isset($_SESSION['usuario']) && $action !== 'login') {
    header('Location: index.php?action=login');
    exit;
}

switch ($action) {

    // ----- Sesión -----
    case 'login':
        $usuarioController->login();
        break;

    case 'salir':
        $usuarioController->salir();
        break;

    case 'inicio':
        $prestamoController->inicio();
        break;

    // ----- Usuarios -----
    case 'usuarios':
        $usuarioController->listar();
        break;

    case 'usuario_crear':
        $usuarioController->crear();
        break;

    case 'usuario_editar':
        $usuarioController->editar();
        break;

    case 'usuario_eliminar':
        $usuarioController->eliminar();
        break;

    case 'usuarios_cargar':
        $usuarioController->cargarCsv();
        break;

    case 'fichas':
        $usuarioController->fichas();
        break;

    // ----- Equipos -----
    case 'equipos':
        $equipoController->listar();
        break;

    case 'equipo_crear':
        $equipoController->crear();
        break;

    case 'equipo_editar':
        $equipoController->editar();
        break;

    case 'equipo_estado':
        $equipoController->cambiarEstado();
        break;

    case 'equipo_eliminar':
        $equipoController->eliminar();
        break;

    case 'equipos_cargar':
        $equipoController->cargarCsv();
        break;

    // ----- Préstamos -----
    case 'prestamos':
        $prestamoController->listar();
        break;

    case 'prestamo_solicitar':
        $prestamoController->solicitar();
        break;

    case 'devolucion':
        $prestamoController->devolver();
        break;

    case 'multas':
        $prestamoController->multas();
        break;

    case 'multa_pagar':
        $prestamoController->pagarMulta();
        break;

    default:
        echo "Acción no reconocida. <a href='index.php'>Volver</a>";
        break;
}
