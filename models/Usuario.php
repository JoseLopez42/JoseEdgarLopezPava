<?php

class Usuario
{
    private PDO $pdo; // Conexión a la base de datos
    public string $documento;
    public string $nombres_aprendiz;
    public string $correo_apre;
    public string $tel_apre;
    public string $contrasena;
    public string $estado_apre;
    public string $ficha;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function listar()
    {
        $sql = "SELECT u.documento, u.nombres_aprendiz, u.correo_apre, u.tel_apre, u.estado_apre, u.ficha,
                       f.nom_forma, f.jornada_forma
                FROM usuario u
                INNER JOIN formacion f ON u.ficha = f.ficha_forma
                ORDER BY u.nombres_aprendiz";

        return $this->pdo->query($sql)->fetchAll();
    }

    public function buscarPorDocumento(string $documento)
    {
        $sql = "SELECT * FROM usuario WHERE documento = :documento";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':documento' => $documento]);

        return $stmt->fetch(); // Una fila o false si no existe
    }

    // Se usa en el inicio de sesión
    public function buscarPorCorreo(string $correo)
    {
        $sql = "SELECT * FROM usuario WHERE correo_apre = :correo";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':correo' => $correo]);

        return $stmt->fetch();
    }

    // Revisa si el correo ya lo tiene otro usuario
    public function correoExiste(string $correo, string $documento)
    {
        $sql = "SELECT documento FROM usuario WHERE correo_apre = :correo AND documento <> :documento";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':correo' => $correo, ':documento' => $documento]);

        return $stmt->fetch() !== false;
    }

    public function guardar()
    {
        // id_rol = 1 (Aprendiz)
        $sql = "INSERT INTO usuario (documento, nombres_aprendiz, correo_apre, tel_apre, contrasena, id_rol, estado_apre, ficha)
                VALUES (:documento, :nombres, :correo, :telefono, :contrasena, 1, :estado, :ficha)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':documento'  => $this->documento,
            ':nombres'    => $this->nombres_aprendiz,
            ':correo'     => $this->correo_apre,
            ':telefono'   => $this->tel_apre,
            ':contrasena' => $this->contrasena,
            ':estado'     => $this->estado_apre,
            ':ficha'      => $this->ficha,
        ]);
    }

    public function actualizar()
    {
        $sql = "UPDATE usuario
                SET nombres_aprendiz = :nombres,
                    correo_apre = :correo,
                    tel_apre = :telefono,
                    estado_apre = :estado,
                    ficha = :ficha
                WHERE documento = :documento";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':documento' => $this->documento,
            ':nombres'   => $this->nombres_aprendiz,
            ':correo'    => $this->correo_apre,
            ':telefono'  => $this->tel_apre,
            ':estado'    => $this->estado_apre,
            ':ficha'     => $this->ficha,
        ]);
    }

    // Un usuario con préstamos no se puede borrar (integridad referencial)
    public function tienePrestamos(string $documento)
    {
        $sql = "SELECT COUNT(*) FROM prestamos WHERE documento = :documento";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':documento' => $documento]);

        return $stmt->fetchColumn() > 0;
    }

    public function eliminar(string $documento)
    {
        $sql = "DELETE FROM usuario WHERE documento = :documento";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':documento' => $documento]);

        return $stmt->rowCount() > 0;
    }
}
