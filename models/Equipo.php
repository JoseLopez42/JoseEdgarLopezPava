<?php

class Equipo
{
    private PDO $pdo;
    public string $serial_pc;
    public int $id_tipo_pc;
    public string $marca_pc;
    public string $model_pc;
    public int $id_ambiente;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function listar()
    {
        $sql = "SELECT e.serial_pc, e.marca_pc, e.model_pc, e.estado_pc, e.disponible_desde,
                       t.nombre_tipo, a.nombre_ambiente
                FROM equipos e
                INNER JOIN tipos_pc t ON e.id_tipo_pc = t.id_tipo_pc
                INNER JOIN ambientes a ON e.id_ambiente = a.id_ambiente
                ORDER BY e.serial_pc";

        return $this->pdo->query($sql)->fetchAll();
    }

    public function buscarPorSerial(string $serial)
    {
        $sql = "SELECT * FROM equipos WHERE serial_pc = :serial";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':serial' => $serial]);

        return $stmt->fetch();
    }

    public function listarTipos()
    {
        return $this->pdo->query("SELECT id_tipo_pc, nombre_tipo FROM tipos_pc ORDER BY nombre_tipo")->fetchAll();
    }

    public function listarAmbientes()
    {
        return $this->pdo->query("SELECT id_ambiente, nombre_ambiente FROM ambientes ORDER BY nombre_ambiente")->fetchAll();
    }

    // Cuántos equipos disponibles hay de cada tipo (para solicitar préstamo)
    public function disponiblesPorTipo()
    {
        $sql = "SELECT t.id_tipo_pc, t.nombre_tipo,
                       (SELECT COUNT(*) FROM equipos e
                        WHERE e.id_tipo_pc = t.id_tipo_pc AND e.estado_pc = 'Disponible') AS disponibles
                FROM tipos_pc t
                ORDER BY t.nombre_tipo";

        return $this->pdo->query($sql)->fetchAll();
    }

    // Cuántos equipos hay en cada estado
    public function contarPorEstado(string $estado)
    {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM equipos WHERE estado_pc = :estado");
        $stmt->execute([':estado' => $estado]);

        return $stmt->fetchColumn();
    }

    // Todo equipo nuevo queda Disponible desde este momento (NOW)
    public function guardar()
    {
        $sql = "INSERT INTO equipos (serial_pc, id_tipo_pc, marca_pc, estado_pc, model_pc, id_ambiente, disponible_desde)
                VALUES (:serial, :tipo, :marca, 'Disponible', :modelo, :ambiente, NOW())";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':serial'   => $this->serial_pc,
            ':tipo'     => $this->id_tipo_pc,
            ':marca'    => $this->marca_pc,
            ':modelo'   => $this->model_pc,
            ':ambiente' => $this->id_ambiente,
        ]);
    }

    public function actualizar()
    {
        $sql = "UPDATE equipos
                SET id_tipo_pc = :tipo,
                    marca_pc = :marca,
                    model_pc = :modelo,
                    id_ambiente = :ambiente
                WHERE serial_pc = :serial";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':serial'   => $this->serial_pc,
            ':tipo'     => $this->id_tipo_pc,
            ':marca'    => $this->marca_pc,
            ':modelo'   => $this->model_pc,
            ':ambiente' => $this->id_ambiente,
        ]);
    }

    /*
     * ESTADOS DEL EQUIPO: Disponible, Prestado, Mantenimiento.
     * Cuando vuelve a Disponible se guarda la hora en disponible_desde,
     * así sabemos cuál lleva más tiempo sin usarse.
     */
    public function cambiarEstado(string $serial, string $estado)
    {
        if ($estado === 'Disponible') {
            $sql = "UPDATE equipos SET estado_pc = :estado, disponible_desde = NOW() WHERE serial_pc = :serial";
        } else {
            $sql = "UPDATE equipos SET estado_pc = :estado WHERE serial_pc = :serial";
        }

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([':estado' => $estado, ':serial' => $serial]);
    }

    /*
     * ASIGNACIÓN AUTOMÁTICA
     * Busca un equipo Disponible del tipo pedido y escoge el que lleva
     * MÁS tiempo disponible (ordenado por disponible_desde de menor a mayor).
     */
    public function buscarDisponible(int $idTipo)
    {
        $sql = "SELECT * FROM equipos
                WHERE id_tipo_pc = :tipo AND estado_pc = 'Disponible'
                ORDER BY disponible_desde ASC, serial_pc ASC
                LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':tipo' => $idTipo]);

        return $stmt->fetch();
    }

    public function tienePrestamos(string $serial)
    {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM prestamos WHERE serial_pc = :serial");
        $stmt->execute([':serial' => $serial]);

        return $stmt->fetchColumn() > 0;
    }

    public function eliminar(string $serial)
    {
        $stmt = $this->pdo->prepare("DELETE FROM equipos WHERE serial_pc = :serial");
        $stmt->execute([':serial' => $serial]);

        return $stmt->rowCount() > 0;
    }

    // El CSV trae el NOMBRE del tipo. Se busca su id y, si no existe, se crea.
    public function buscarOCrearTipo(string $nombre)
    {
        $stmt = $this->pdo->prepare("SELECT id_tipo_pc FROM tipos_pc WHERE nombre_tipo = :nombre");
        $stmt->execute([':nombre' => $nombre]);
        $id = $stmt->fetchColumn();

        if ($id) {
            return (int) $id;
        }

        $stmt = $this->pdo->prepare("INSERT INTO tipos_pc (nombre_tipo) VALUES (:nombre)");
        $stmt->execute([':nombre' => $nombre]);

        return (int) $this->pdo->lastInsertId();
    }

    public function buscarOCrearAmbiente(string $nombre)
    {
        $stmt = $this->pdo->prepare("SELECT id_ambiente FROM ambientes WHERE nombre_ambiente = :nombre");
        $stmt->execute([':nombre' => $nombre]);
        $id = $stmt->fetchColumn();

        if ($id) {
            return (int) $id;
        }

        $stmt = $this->pdo->prepare("INSERT INTO ambientes (nombre_ambiente) VALUES (:nombre)");
        $stmt->execute([':nombre' => $nombre]);

        return (int) $this->pdo->lastInsertId();
    }
}
