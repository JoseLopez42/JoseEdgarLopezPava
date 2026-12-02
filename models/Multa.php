<?php

class Multa
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /*
     * LÓGICA DE MULTAS
     * 1. Si devolvió antes de la fecha límite, no hay multa.
     * 2. Se cuentan las horas de retraso. Una fracción cuenta como hora completa (ceil).
     * 3. Se recorre hora por hora: si es sábado o domingo suma a horas_fin_semana,
     *    si no, a horas_normales.
     * 4. Total = horas normales x 2.000 + horas fin de semana x 1.000
     *
     * Ejemplo: límite viernes 6:00 p. m., devuelto sábado 9:30 a. m.
     *   6 horas del viernes x 2.000 = 12.000
     *   10 horas del sábado x 1.000 = 10.000   -> Total 22.000
     */
    public function calcular(string $fechaLimite, string $fechaDevolucion)
    {
        $limite = new DateTime($fechaLimite);
        $devolucion = new DateTime($fechaDevolucion);

        $horasNormales = 0;
        $horasFinSemana = 0;

        if ($devolucion > $limite) {
            $segundos = $devolucion->getTimestamp() - $limite->getTimestamp();
            $horas = ceil($segundos / 3600);

            $hora = clone $limite;
            for ($i = 0; $i < $horas; $i++) {
                $dia = $hora->format('N'); // 1 = lunes ... 6 = sábado, 7 = domingo
                if ($dia >= 6) {
                    $horasFinSemana++;
                } else {
                    $horasNormales++;
                }
                $hora->modify('+1 hour');
            }
        }

        $total = ($horasNormales * VALOR_HORA_MULTA)
               + ($horasFinSemana * VALOR_HORA_MULTA * (1 - DESCUENTO_FIN_SEMANA));

        return [
            'horas_normales'   => $horasNormales,
            'horas_fin_semana' => $horasFinSemana,
            'valor_total'      => $total,
        ];
    }

    public function guardar(int $idPrestamo, array $calculo)
    {
        $sql = "INSERT INTO multas (id_prestamo, horas_normales, horas_fin_semana, valor_hora, valor_total)
                VALUES (:prestamo, :normales, :fin_semana, :valor_hora, :total)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':prestamo'   => $idPrestamo,
            ':normales'   => $calculo['horas_normales'],
            ':fin_semana' => $calculo['horas_fin_semana'],
            ':valor_hora' => VALOR_HORA_MULTA,
            ':total'      => $calculo['valor_total'],
        ]);
    }

    public function listar()
    {
        $sql = "SELECT m.*, p.documento, p.serial_pc, p.fecha_limite, p.fecha_devolucion, u.nombres_aprendiz
                FROM multas m
                INNER JOIN prestamos p ON m.id_prestamo = p.id_prestamo
                INNER JOIN usuario u ON p.documento = u.documento
                ORDER BY m.estado_multa DESC, m.id_multa DESC";

        return $this->pdo->query($sql)->fetchAll();
    }

    // Un aprendiz con multa sin pagar no puede pedir otro equipo
    public function tieneMultaPendiente(string $documento)
    {
        $sql = "SELECT COUNT(*) FROM multas m
                INNER JOIN prestamos p ON m.id_prestamo = p.id_prestamo
                WHERE p.documento = :documento AND m.estado_multa = 'Pendiente'";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':documento' => $documento]);

        return $stmt->fetchColumn() > 0;
    }

    public function totalPendiente()
    {
        return $this->pdo->query("SELECT IFNULL(SUM(valor_total), 0) FROM multas WHERE estado_multa = 'Pendiente'")->fetchColumn();
    }

    public function pagar(int $idMulta)
    {
        $sql = "UPDATE multas SET estado_multa = 'Pagada', fecha_pago = NOW() WHERE id_multa = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([':id' => $idMulta]);
    }
}
