<?php

class UsuarioController
{
    private Usuario $usuarioModel;
    private Formacion $formacionModel;

    public function __construct(Usuario $usuarioModel, Formacion $formacionModel)
    {
        $this->usuarioModel = $usuarioModel;
        $this->formacionModel = $formacionModel;
    }

    // ================= INICIO DE SESIÓN =================

    public function login()
    {
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $usuario = $this->usuarioModel->buscarPorCorreo(trim($_POST['correo']));

            // password_verify compara la contraseña escrita con la encriptada
            if (!$usuario || !password_verify($_POST['contrasena'], $usuario['contrasena'])) {
                $error = 'Correo o contraseña incorrectos.';
            } elseif ($usuario['estado_apre'] !== 'Activo') {
                $error = 'Su usuario está inactivo.';
            } else {
                // Guardamos los datos del aprendiz en la sesión
                $_SESSION['usuario'] = [
                    'documento' => $usuario['documento'],
                    'nombre'    => $usuario['nombres_aprendiz'],
                ];
                header('Location: index.php?action=inicio');
                exit;
            }
        }

        require __DIR__ . '/../views/auth/login.php';
    }

    public function salir()
    {
        session_destroy();
        header('Location: index.php?action=login');
        exit;
    }

    // ================= CRUD DE USUARIOS =================

    public function listar()
    {
        $usuarios = $this->usuarioModel->listar();

        require __DIR__ . '/../views/usuarios/index.php';
    }

    public function crear()
    {
        $errores = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $errores = $this->validar($_POST, false);

            if (count($errores) === 0) {
                $this->pasarDatosAlModelo($_POST);
                // La contraseña inicial es el documento, encriptada
                $this->usuarioModel->contrasena = password_hash($_POST['documento'], PASSWORD_DEFAULT);
                $this->usuarioModel->guardar();

                $_SESSION['mensaje'] = ['ok', 'Usuario creado. Su contraseña inicial es su número de documento.'];
                header('Location: index.php?action=usuarios');
                exit;
            }
        }

        $usuario = $_POST;          // Para no perder lo que escribió si hay errores
        $fichas = $this->formacionModel->listar();
        $editando = false;

        require __DIR__ . '/../views/usuarios/formulario.php';
    }

    public function editar()
    {
        $errores = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $errores = $this->validar($_POST, true);

            if (count($errores) === 0) {
                $this->pasarDatosAlModelo($_POST);
                $this->usuarioModel->actualizar();

                $_SESSION['mensaje'] = ['ok', 'Usuario actualizado.'];
                header('Location: index.php?action=usuarios');
                exit;
            }
            $usuario = $_POST;
        } else {
            // GET: buscamos el usuario para llenar el formulario
            $usuario = $this->usuarioModel->buscarPorDocumento($_GET['documento'] ?? '');

            if (!$usuario) {
                echo "Usuario no encontrado. <a href='index.php?action=usuarios'>Volver</a>";
                return;
            }
        }

        $fichas = $this->formacionModel->listar();
        $editando = true;

        require __DIR__ . '/../views/usuarios/formulario.php';
    }

    public function eliminar()
    {
        $documento = $_GET['documento'] ?? '';

        if ($documento === $_SESSION['usuario']['documento']) {
            $_SESSION['mensaje'] = ['error', 'No puede eliminar su propio usuario.'];
        } elseif ($this->usuarioModel->tienePrestamos($documento)) {
            // No se borra para no perder el historial de préstamos
            $_SESSION['mensaje'] = ['error', 'El usuario tiene préstamos registrados. No se puede eliminar, puede inactivarlo.'];
        } else {
            $this->usuarioModel->eliminar($documento);
            $_SESSION['mensaje'] = ['ok', 'Usuario eliminado.'];
        }

        header('Location: index.php?action=usuarios');
        exit;
    }

    // Copia los datos del formulario (o del CSV) a las propiedades del modelo
    private function pasarDatosAlModelo($datos)
    {
        $this->usuarioModel->documento = trim($datos['documento']);
        $this->usuarioModel->nombres_aprendiz = trim($datos['nombres_aprendiz']);
        $this->usuarioModel->correo_apre = strtolower(trim($datos['correo_apre']));
        $this->usuarioModel->tel_apre = trim($datos['tel_apre']);
        $this->usuarioModel->estado_apre = !empty($datos['estado_apre']) ? $datos['estado_apre'] : 'Activo';
        $this->usuarioModel->ficha = trim($datos['ficha']);
    }

    // Reglas para crear o editar un usuario (se usan en el formulario y en el CSV)
    private function validar($datos, $editando)
    {
        $errores = [];
        $documento = trim($datos['documento'] ?? '');
        $correo = strtolower(trim($datos['correo_apre'] ?? ''));

        if (!ctype_digit($documento) || strlen($documento) < 5 || strlen($documento) > 15) {
            $errores[] = 'El documento debe tener solo números (5 a 15 dígitos).';
        }
        if (trim($datos['nombres_aprendiz'] ?? '') === '') {
            $errores[] = 'Escriba el nombre.';
        }
        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $errores[] = 'El correo no es válido.';
        }
        if (!ctype_digit(trim($datos['tel_apre'] ?? '')) || strlen(trim($datos['tel_apre'])) < 7) {
            $errores[] = 'El teléfono debe tener solo números (mínimo 7).';
        }
        if (!$this->formacionModel->existe(trim($datos['ficha'] ?? ''))) {
            $errores[] = 'La ficha no existe. Cárguela primero en Fichas.';
        }
        if (!$editando && $this->usuarioModel->buscarPorDocumento($documento)) {
            $errores[] = 'Ya existe un usuario con el documento ' . $documento . '.';
        }
        if ($this->usuarioModel->correoExiste($correo, $documento)) {
            $errores[] = 'El correo ' . $correo . ' ya está registrado.';
        }

        return $errores;
    }

    // ================= CARGA DE USUARIOS POR CSV =================

    public function cargarCsv()
    {
        $resultado = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!archivoValido($_FILES['archivo'] ?? null)) {
                $_SESSION['mensaje'] = ['error', 'Seleccione un archivo .csv o .txt'];
                header('Location: index.php?action=usuarios_cargar');
                exit;
            }

            $csv = leerCsv($_FILES['archivo']['tmp_name']);
            $faltan = array_diff(['documento', 'nombres_aprendiz', 'correo_apre', 'tel_apre', 'ficha'], $csv['columnas']);

            if (count($faltan) > 0) {
                $_SESSION['mensaje'] = ['error', 'Faltan columnas en el archivo: ' . implode(', ', $faltan)];
                header('Location: index.php?action=usuarios_cargar');
                exit;
            }

            // Cada fila se valida igual que en el formulario
            $resultado = [];
            foreach ($csv['filas'] as $fila) {
                $errores = $this->validar($fila, false);

                if (count($errores) > 0) {
                    $resultado[] = ['linea' => $fila['linea'], 'dato' => $fila['documento'], 'ok' => false, 'detalle' => implode(' ', $errores)];
                } else {
                    $this->pasarDatosAlModelo($fila);
                    $this->usuarioModel->contrasena = password_hash($fila['documento'], PASSWORD_DEFAULT);
                    $this->usuarioModel->guardar();
                    $resultado[] = ['linea' => $fila['linea'], 'dato' => $fila['documento'], 'ok' => true, 'detalle' => 'Creado: ' . $fila['nombres_aprendiz']];
                }
            }
        }

        require __DIR__ . '/../views/usuarios/cargar.php';
    }

    // ================= FICHAS (se cargan por CSV) =================

    public function fichas()
    {
        $resultado = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!archivoValido($_FILES['archivo'] ?? null)) {
                $_SESSION['mensaje'] = ['error', 'Seleccione un archivo .csv o .txt'];
                header('Location: index.php?action=fichas');
                exit;
            }

            $csv = leerCsv($_FILES['archivo']['tmp_name']);
            $faltan = array_diff(['ficha_forma', 'nom_forma', 'nivel_forma', 'jornada_forma', 'ambiente'], $csv['columnas']);

            if (count($faltan) > 0) {
                $_SESSION['mensaje'] = ['error', 'Faltan columnas en el archivo: ' . implode(', ', $faltan)];
                header('Location: index.php?action=fichas');
                exit;
            }

            $jornadas = ['Diurna', 'Nocturna', 'Mixta', 'Fin de semana'];
            $resultado = [];

            foreach ($csv['filas'] as $fila) {
                $errores = [];
                if (!ctype_digit($fila['ficha_forma'])) $errores[] = 'La ficha debe tener solo números.';
                if ($fila['nom_forma'] === '') $errores[] = 'Falta el nombre de la formación.';
                if (!in_array($fila['jornada_forma'], $jornadas)) $errores[] = 'Jornada no válida (Diurna, Nocturna, Mixta o Fin de semana).';
                if ($fila['nivel_forma'] === '' || $fila['ambiente'] === '') $errores[] = 'Falta el nivel o el ambiente.';
                if ($this->formacionModel->existe($fila['ficha_forma'])) $errores[] = 'La ficha ya existe.';

                if (count($errores) > 0) {
                    $resultado[] = ['linea' => $fila['linea'], 'dato' => $fila['ficha_forma'], 'ok' => false, 'detalle' => implode(' ', $errores)];
                    continue;
                }

                $this->formacionModel->ficha_forma = $fila['ficha_forma'];
                $this->formacionModel->nom_forma = $fila['nom_forma'];
                $this->formacionModel->id_nivel_forma = $this->formacionModel->buscarOCrearNivel($fila['nivel_forma']);
                $this->formacionModel->jornada_forma = $fila['jornada_forma'];
                $this->formacionModel->id_ambiente = $this->formacionModel->buscarOCrearAmbiente($fila['ambiente']);
                $this->formacionModel->guardar();

                $resultado[] = ['linea' => $fila['linea'], 'dato' => $fila['ficha_forma'], 'ok' => true, 'detalle' => 'Creada: ' . $fila['nom_forma']];
            }
        }

        $fichas = $this->formacionModel->listar();

        require __DIR__ . '/../views/formacion/index.php';
    }
}
