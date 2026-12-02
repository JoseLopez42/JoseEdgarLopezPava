<?php

class EquipoController
{
    private Equipo $equipoModel;

    public function __construct(Equipo $equipoModel)
    {
        $this->equipoModel = $equipoModel;
    }

    public function listar()
    {
        $equipos = $this->equipoModel->listar();
        $disponibles = $this->equipoModel->contarPorEstado('Disponible');
        $prestados = $this->equipoModel->contarPorEstado('Prestado');
        $mantenimiento = $this->equipoModel->contarPorEstado('Mantenimiento');

        require __DIR__ . '/../views/pcs/listar.php';
    }

    public function crear()
    {
        $errores = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $errores = $this->validar($_POST, false);

            if (count($errores) === 0) {
                $this->pasarDatosAlModelo($_POST);
                $this->equipoModel->guardar();

                $_SESSION['mensaje'] = ['ok', 'Equipo registrado como Disponible.'];
                header('Location: index.php?action=equipos');
                exit;
            }
        }

        $equipo = $_POST;
        $tipos = $this->equipoModel->listarTipos();
        $ambientes = $this->equipoModel->listarAmbientes();
        $editando = false;

        require __DIR__ . '/../views/pcs/formulario.php';
    }

    public function editar()
    {
        $errores = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $errores = $this->validar($_POST, true);

            if (count($errores) === 0) {
                $this->pasarDatosAlModelo($_POST);
                $this->equipoModel->actualizar();

                $_SESSION['mensaje'] = ['ok', 'Equipo actualizado.'];
                header('Location: index.php?action=equipos');
                exit;
            }
            $equipo = $_POST;
        } else {
            $equipo = $this->equipoModel->buscarPorSerial($_GET['serial'] ?? '');

            if (!$equipo) {
                echo "Equipo no encontrado. <a href='index.php?action=equipos'>Volver</a>";
                return;
            }
        }

        $tipos = $this->equipoModel->listarTipos();
        $ambientes = $this->equipoModel->listarAmbientes();
        $editando = true;

        require __DIR__ . '/../views/pcs/formulario.php';
    }

    private function pasarDatosAlModelo($datos)
    {
        $this->equipoModel->serial_pc = strtoupper(trim($datos['serial_pc']));
        $this->equipoModel->id_tipo_pc = (int) $datos['id_tipo_pc'];
        $this->equipoModel->marca_pc = trim($datos['marca_pc']);
        $this->equipoModel->model_pc = trim($datos['model_pc']);
        $this->equipoModel->id_ambiente = (int) $datos['id_ambiente'];
    }

    private function validar($datos, $editando)
    {
        $errores = [];
        $serial = strtoupper(trim($datos['serial_pc'] ?? ''));

        if (strlen($serial) < 3) {
            $errores[] = 'El serial debe tener mínimo 3 caracteres.';
        }
        if ((int) ($datos['id_tipo_pc'] ?? 0) <= 0) {
            $errores[] = 'Seleccione el tipo de equipo.';
        }
        if ((int) ($datos['id_ambiente'] ?? 0) <= 0) {
            $errores[] = 'Seleccione el ambiente.';
        }
        if (trim($datos['marca_pc'] ?? '') === '' || trim($datos['model_pc'] ?? '') === '') {
            $errores[] = 'Escriba la marca y el modelo.';
        }
        if (!$editando && $this->equipoModel->buscarPorSerial($serial)) {
            $errores[] = 'Ya existe un equipo con el serial ' . $serial . '.';
        }

        return $errores;
    }

    /*
     * Cambio de estado manual: Disponible <-> Mantenimiento.
     * Un equipo Prestado solo cambia cuando se registra la devolución.
     */
    public function cambiarEstado()
    {
        $equipo = $this->equipoModel->buscarPorSerial($_GET['serial'] ?? '');
        $nuevoEstado = $_GET['estado'] ?? '';

        if (!$equipo) {
            $_SESSION['mensaje'] = ['error', 'El equipo no existe.'];
        } elseif ($equipo['estado_pc'] === 'Prestado') {
            $_SESSION['mensaje'] = ['error', 'El equipo está prestado. Su estado cambia al registrar la devolución.'];
        } elseif ($nuevoEstado !== 'Disponible' && $nuevoEstado !== 'Mantenimiento') {
            $_SESSION['mensaje'] = ['error', 'Estado no válido.'];
        } else {
            $this->equipoModel->cambiarEstado($equipo['serial_pc'], $nuevoEstado);
            $_SESSION['mensaje'] = ['ok', 'El equipo ' . $equipo['serial_pc'] . ' ahora está en ' . $nuevoEstado . '.'];
        }

        header('Location: index.php?action=equipos');
        exit;
    }

    public function eliminar()
    {
        $serial = $_GET['serial'] ?? '';
        $equipo = $this->equipoModel->buscarPorSerial($serial);

        if (!$equipo) {
            $_SESSION['mensaje'] = ['error', 'El equipo no existe.'];
        } elseif ($equipo['estado_pc'] === 'Prestado' || $this->equipoModel->tienePrestamos($serial)) {
            $_SESSION['mensaje'] = ['error', 'El equipo tiene préstamos en el historial. No se puede eliminar, puede pasarlo a Mantenimiento.'];
        } else {
            $this->equipoModel->eliminar($serial);
            $_SESSION['mensaje'] = ['ok', 'Equipo eliminado.'];
        }

        header('Location: index.php?action=equipos');
        exit;
    }

    // ================= CARGA DE EQUIPOS POR CSV =================

    public function cargarCsv()
    {
        $resultado = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!archivoValido($_FILES['archivo'] ?? null)) {
                $_SESSION['mensaje'] = ['error', 'Seleccione un archivo .csv o .txt'];
                header('Location: index.php?action=equipos_cargar');
                exit;
            }

            $csv = leerCsv($_FILES['archivo']['tmp_name']);
            $faltan = array_diff(['serial_pc', 'tipo_pc', 'marca_pc', 'model_pc', 'ambiente'], $csv['columnas']);

            if (count($faltan) > 0) {
                $_SESSION['mensaje'] = ['error', 'Faltan columnas en el archivo: ' . implode(', ', $faltan)];
                header('Location: index.php?action=equipos_cargar');
                exit;
            }

            $resultado = [];
            foreach ($csv['filas'] as $fila) {
                // El CSV trae nombres: buscamos (o creamos) el id del tipo y del ambiente
                $fila['id_tipo_pc'] = $fila['tipo_pc'] !== '' ? $this->equipoModel->buscarOCrearTipo($fila['tipo_pc']) : 0;
                $fila['id_ambiente'] = $fila['ambiente'] !== '' ? $this->equipoModel->buscarOCrearAmbiente($fila['ambiente']) : 0;

                $errores = $this->validar($fila, false);

                if (count($errores) > 0) {
                    $resultado[] = ['linea' => $fila['linea'], 'dato' => $fila['serial_pc'], 'ok' => false, 'detalle' => implode(' ', $errores)];
                } else {
                    $this->pasarDatosAlModelo($fila);
                    $this->equipoModel->guardar();
                    $resultado[] = ['linea' => $fila['linea'], 'dato' => $fila['serial_pc'], 'ok' => true, 'detalle' => 'Creado: ' . $fila['tipo_pc'] . ' ' . $fila['marca_pc'] . ' ' . $fila['model_pc']];
                }
            }
        }

        require __DIR__ . '/../views/pcs/cargar.php';
    }
}
