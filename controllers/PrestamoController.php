<?php

class PrestamoController
{
    private PDO $pdo; // Se necesita para la transacción del préstamo
    private Prestamo $prestamoModel;
    private Equipo $equipoModel;
    private Usuario $usuarioModel;
    private Multa $multaModel;

    public function __construct(PDO $pdo, Prestamo $prestamoModel, Equipo $equipoModel, Usuario $usuarioModel, Multa $multaModel)
    {
        $this->pdo = $pdo;
        $this->prestamoModel = $prestamoModel;
        $this->equipoModel = $equipoModel;
        $this->usuarioModel = $usuarioModel;
        $this->multaModel = $multaModel;
    }

    public function inicio()
    {
        $disponibles = $this->equipoModel->contarPorEstado('Disponible');
        $prestados = $this->equipoModel->contarPorEstado('Prestado');
        $mantenimiento = $this->equipoModel->contarPorEstado('Mantenimiento');
        $totalMultas = $this->multaModel->totalPendiente();
        $activos = $this->prestamoModel->listarActivos();

        require __DIR__ . '/../views/inicio.php';
    }

    public function listar()
    {
        $prestamos = $this->prestamoModel->listar();

        require __DIR__ . '/../views/stock/listar.php';
    }

    /*
     * SOLICITAR PRÉSTAMO
     * El aprendiz pide un TIPO de equipo y el sistema decide solo:
     *  - NIEGA si: está inactivo, tiene multa pendiente, ya tiene un equipo
     *    sin devolver o no hay equipos disponibles de ese tipo.
     *  - APRUEBA si pasa todo: asigna el equipo que lleva más tiempo disponible
     *    y lo cambia a Prestado.
     * En los dos casos guarda la solicitud y le envía un correo al aprendiz.
     */
    public function solicitar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $documento = trim($_POST['documento']);
            $idTipo = (int) ($_POST['id_tipo_pc'] ?? 0);
            $aprendiz = $this->usuarioModel->buscarPorDocumento($documento);

            if (!$aprendiz) {
                $_SESSION['mensaje'] = ['error', 'No existe un aprendiz con el documento ' . $documento . '.'];
                header('Location: index.php?action=prestamo_solicitar');
                exit;
            }
            if ($idTipo <= 0) {
                $_SESSION['mensaje'] = ['error', 'Seleccione el tipo de equipo.'];
                header('Location: index.php?action=prestamo_solicitar');
                exit;
            }

            // 1. Revisamos las condiciones
            $motivo = null;
            $equipo = false;

            if ($aprendiz['estado_apre'] !== 'Activo') {
                $motivo = 'El aprendiz está inactivo.';
            } elseif ($this->multaModel->tieneMultaPendiente($documento)) {
                $motivo = 'El aprendiz tiene una multa pendiente por pagar.';
            } elseif ($this->prestamoModel->tienePrestamoActivo($documento)) {
                $motivo = 'El aprendiz ya tiene un equipo sin devolver.';
            } else {
                $equipo = $this->equipoModel->buscarDisponible($idTipo);
                if (!$equipo) {
                    $motivo = 'No hay equipos disponibles de ese tipo en este momento.';
                }
            }

            $aprobado = ($motivo === null);

            // 2. Guardamos con una transacción: o se guarda todo o no se guarda nada
            try {
                $this->pdo->beginTransaction();

                $this->prestamoModel->documento = $documento;
                $this->prestamoModel->id_tipo_pc = $idTipo;
                $this->prestamoModel->serial_pc = $aprobado ? $equipo['serial_pc'] : null;
                $this->prestamoModel->fecha_limite = $aprobado ? $this->prestamoModel->calcularFechaLimite() : null;
                $this->prestamoModel->estado_prestamo = $aprobado ? 'Aprobado' : 'Negado';
                $this->prestamoModel->motivo = $motivo;
                $idPrestamo = $this->prestamoModel->guardar();

                if ($aprobado) {
                    $this->equipoModel->cambiarEstado($equipo['serial_pc'], 'Prestado');
                }

                $this->pdo->commit();

            } catch (PDOException $e) {
                $this->pdo->rollBack();
                $_SESSION['mensaje'] = ['error', 'No se pudo registrar el préstamo. Revise los datos e intente de nuevo.'];
                header('Location: index.php?action=prestamo_solicitar');
                exit;
            }

            // 3. Enviamos el correo con los datos de la solicitud
            $prestamo = $this->prestamoModel->buscarPorId($idPrestamo);
            $enviado = enviarCorreo(
                $prestamo['correo_apre'],
                $prestamo['nombres_aprendiz'],
                'Solicitud de préstamo #' . $idPrestamo . ': ' . $prestamo['estado_prestamo'],
                $this->armarCorreo($prestamo)
            );

            if ($aprobado) {
                $texto = 'Préstamo APROBADO. Equipo asignado: ' . $prestamo['serial_pc'] . ' (' . $prestamo['marca_pc'] . ' ' . $prestamo['model_pc'] . '). '
                       . 'Devolver antes de ' . date('d/m/Y h:i a', strtotime($prestamo['fecha_limite'])) . '.';
            } else {
                $texto = 'Préstamo NEGADO: ' . $motivo;
            }
            $texto .= $enviado ? ' Se envió el correo al aprendiz.' : ' (El correo no se envió: revise config/correo.php)';

            $_SESSION['mensaje'] = [$aprobado ? 'ok' : 'error', $texto];
            header('Location: index.php?action=prestamos');
            exit;
        }

        $tipos = $this->equipoModel->disponiblesPorTipo();

        require __DIR__ . '/../views/stock/registrar.php';
    }

    // Arma el mensaje del correo con los datos de la solicitud
    private function armarCorreo($p)
    {
        $html = '<h2>Préstamo de Equipos - Centro de Teletrabajo Barrial</h2>';
        $html .= '<p>Hola <b>' . htmlspecialchars($p['nombres_aprendiz']) . '</b>,</p>';

        if ($p['estado_prestamo'] === 'Aprobado') {
            $html .= '<p>Tu solicitud de préstamo fue <b style="color:green">APROBADA</b>.</p>';
            $html .= '<p><b>Solicitud:</b> #' . $p['id_prestamo'] . '<br>';
            $html .= '<b>Fecha:</b> ' . date('d/m/Y h:i a', strtotime($p['fecha_solicitud'])) . '<br>';
            $html .= '<b>Equipo:</b> ' . $p['serial_pc'] . ' - ' . $p['nombre_tipo'] . ' ' . $p['marca_pc'] . ' ' . $p['model_pc'] . '<br>';
            $html .= '<b>Ambiente:</b> ' . $p['nombre_ambiente'] . '<br>';
            $html .= '<b>Devolver antes de:</b> ' . date('d/m/Y h:i a', strtotime($p['fecha_limite'])) . '</p>';
            $html .= '<p>Cada hora de retraso tiene una multa de $' . number_format(VALOR_HORA_MULTA, 0, ',', '.') . ' (50 % menos en fin de semana).</p>';
        } else {
            $html .= '<p>Tu solicitud de préstamo fue <b style="color:red">NEGADA</b>.</p>';
            $html .= '<p><b>Solicitud:</b> #' . $p['id_prestamo'] . '<br>';
            $html .= '<b>Fecha:</b> ' . date('d/m/Y h:i a', strtotime($p['fecha_solicitud'])) . '<br>';
            $html .= '<b>Tipo de equipo:</b> ' . $p['nombre_tipo'] . '<br>';
            $html .= '<b>Motivo:</b> ' . $p['motivo'] . '</p>';
        }

        return $html;
    }

    /*
     * DEVOLUCIÓN
     * La fecha y hora las pone el sistema (NOW). Si se pasó de la fecha límite,
     * se calcula y se guarda la multa. El equipo vuelve a Disponible
     * (o a Mantenimiento si llegó con daños).
     */
    public function devolver()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $idPrestamo = (int) $_POST['id_prestamo'];
            $prestamo = $this->prestamoModel->buscarPorId($idPrestamo);

            if (!$prestamo || $prestamo['estado_prestamo'] !== 'Aprobado') {
                $_SESSION['mensaje'] = ['error', 'El préstamo no existe o ya fue devuelto.'];
                header('Location: index.php?action=devolucion');
                exit;
            }

            $nuevoEstado = isset($_POST['mantenimiento']) ? 'Mantenimiento' : 'Disponible';

            try {
                $this->pdo->beginTransaction();

                $this->prestamoModel->registrarDevolucion($idPrestamo, trim($_POST['observaciones']));
                $this->equipoModel->cambiarEstado($prestamo['serial_pc'], $nuevoEstado);

                // Volvemos a leer el préstamo para tener la fecha de devolución que puso el sistema
                $devuelto = $this->prestamoModel->buscarPorId($idPrestamo);
                $calculo = $this->multaModel->calcular($devuelto['fecha_limite'], $devuelto['fecha_devolucion']);

                if ($calculo['valor_total'] > 0) {
                    $this->multaModel->guardar($idPrestamo, $calculo);
                }

                $this->pdo->commit();

            } catch (PDOException $e) {
                $this->pdo->rollBack();
                $_SESSION['mensaje'] = ['error', 'No se pudo registrar la devolución. Intente de nuevo.'];
                header('Location: index.php?action=devolucion');
                exit;
            }

            if ($calculo['valor_total'] > 0) {
                $_SESSION['mensaje'] = ['error', 'Devolución con retraso: ' . $calculo['horas_normales'] . ' h normales y '
                    . $calculo['horas_fin_semana'] . ' h de fin de semana. Multa de $' . number_format($calculo['valor_total'], 0, ',', '.')
                    . '. El equipo quedó en ' . $nuevoEstado . '.'];
            } else {
                $_SESSION['mensaje'] = ['ok', 'Devolución registrada a tiempo, sin multa. El equipo quedó en ' . $nuevoEstado . '.'];
            }
            header('Location: index.php?action=devolucion');
            exit;
        }

        // GET: lista de préstamos activos y, si eligió uno, sus datos
        $activos = $this->prestamoModel->listarActivos();
        $elegido = null;
        $calculo = null;

        if (isset($_GET['id'])) {
            $elegido = $this->prestamoModel->buscarPorId((int) $_GET['id']);
            if ($elegido && $elegido['estado_prestamo'] === 'Aprobado') {
                // Vista previa: cuánto sería la multa si se devuelve ahora
                $calculo = $this->multaModel->calcular($elegido['fecha_limite'], date('Y-m-d H:i:s'));
            } else {
                $elegido = null;
            }
        }

        require __DIR__ . '/../views/stock/devolver.php';
    }

    // ================= MULTAS =================

    public function multas()
    {
        $multas = $this->multaModel->listar();
        $totalMultas = $this->multaModel->totalPendiente();

        require __DIR__ . '/../views/stock/multas.php';
    }

    public function pagarMulta()
    {
        $this->multaModel->pagar((int) ($_GET['id'] ?? 0));

        $_SESSION['mensaje'] = ['ok', 'Multa pagada. El aprendiz ya puede pedir préstamos.'];
        header('Location: index.php?action=multas');
        exit;
    }
}
