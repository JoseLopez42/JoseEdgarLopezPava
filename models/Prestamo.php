<?php

class Prestamo
{
    private PDO $pdo;
    public string $documento;
    public int $id_tipo_pc;
    public ?string $serial_pc;
    public ?string $fecha_limite;
    public string $estado_prestamo;
    public ?string $motivo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Consulta con todos los datos del préstamo (aprendiz, tipo, equipo y multa)
    private function consultaBase()
    {
        return "SELECT p.*, u.nombres_aprendiz, u.correo_apre, t.nombre_tipo,
                       e.marca_pc, e.model_pc, a.nombre_ambiente,
                       m.valor_total, m.estado_multa
                FROM prestamos p
                INNER JOIN usuario u ON p.documento = u.documento
                INNER JOIN tipos_pc t ON p.id_tipo_pc = t.id_tipo_pc
                LEFT JOIN equipos e ON p.serial_pc = e.serial_pc
                LEFT JOIN ambientes a ON e.id_ambiente = a.id_ambiente
                LEFT JOIN multas m ON p.id_prestamo = m.id_prestamo";
    }

    public function listar()
    {
        $sql = $this->consultaBase() . " ORDER BY p.id_prestamo DESC";

        return $this->pdo->query($sql)->fetchAll();
    }

    // Préstamos con el equipo todavía en manos del aprendiz
    public function listarActivos()
    {
        $sql = $this->consultaBase() . " WHERE p.estado_prestamo = 'Aprobado' ORDER BY p.fecha_limite";

        return $this->pdo->query($sql)->fetchAll();
    }

    public function buscarPorId(int $id)
    {
        $sql = $this->consultaBase() . " WHERE p.id_prestamo = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch();
    }

    // ¿El aprendiz ya tiene un equipo sin devolver?
    public function tienePrestamoActivo(string $documento)
    {
        $sql = "SELECT COUNT(*) FROM prestamos WHERE documento = :documento AND estado_prestamo = 'Aprobado'";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':documento' => $documento]);

        return $stmt->fetchColumn() > 0;
    }

    // Guarda la solicitud (aprobada o negada) y devuelve el id creado
    public function guardar()
    {
        $sql = "INSERT INTO prestamos (documento, id_tipo_pc, serial_pc, fecha_solicitud, fecha_limite, estado_prestamo, motivo)
                VALUES (:documento, :tipo, :serial, NOW(), :limite, :estado, :motivo)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':documento' => $this->documento,
            ':tipo'      => $this->id_tipo_pc,
            ':serial'    => $this->serial_pc,
            ':limite'    => $this->fecha_limite,
            ':estado'    => $this->estado_prestamo,
            ':motivo'    => $this->motivo,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    // La fecha de devolución la pone el sistema con NOW()
    public function registrarDevolucion(int $id, string $observaciones)
    {
        $sql = "UPDATE prestamos
                SET fecha_devolucion = NOW(),
                    estado_prestamo = 'Devuelto',
                    observaciones = :observaciones
                WHERE id_prestamo = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([':observaciones' => $observaciones, ':id' => $id]);
    }

    // Hoy a las 6:00 p. m.; si ya pasó esa hora, mañana a las 6:00 p. m.
    public function calcularFechaLimite()
    {
        $limite = new DateTime();
        $limite->setTime(HORA_LIMITE, 0, 0);

        if (new DateTime() >= $limite) {
            $limite->modify('+1 day');
        }

        return $limite->format('Y-m-d H:i:s');
    }
}
