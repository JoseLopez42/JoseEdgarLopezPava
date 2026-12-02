<?php

class Formacion
{
    private PDO $pdo;
    public string $ficha_forma;
    public string $nom_forma;
    public int $id_nivel_forma;
    public string $jornada_forma;
    public int $id_ambiente;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function listar()
    {
        $sql = "SELECT f.ficha_forma, f.nom_forma, f.jornada_forma, n.nombre_nivel, a.nombre_ambiente
                FROM formacion f
                INNER JOIN niveles_formacion n ON f.id_nivel_forma = n.id_nivel_forma
                INNER JOIN ambientes a ON f.id_ambiente = a.id_ambiente
                ORDER BY f.ficha_forma";

        return $this->pdo->query($sql)->fetchAll();
    }

    public function existe(string $ficha)
    {
        $sql = "SELECT ficha_forma FROM formacion WHERE ficha_forma = :ficha";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':ficha' => $ficha]);

        return $stmt->fetch() !== false;
    }

    public function guardar()
    {
        $sql = "INSERT INTO formacion (ficha_forma, nom_forma, id_nivel_forma, jornada_forma, id_ambiente)
                VALUES (:ficha, :nombre, :nivel, :jornada, :ambiente)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':ficha'    => $this->ficha_forma,
            ':nombre'   => $this->nom_forma,
            ':nivel'    => $this->id_nivel_forma,
            ':jornada'  => $this->jornada_forma,
            ':ambiente' => $this->id_ambiente,
        ]);
    }

    // El CSV trae el NOMBRE del nivel. Se busca su id y, si no existe, se crea.
    public function buscarOCrearNivel(string $nombre)
    {
        $stmt = $this->pdo->prepare("SELECT id_nivel_forma FROM niveles_formacion WHERE nombre_nivel = :nombre");
        $stmt->execute([':nombre' => $nombre]);
        $id = $stmt->fetchColumn();

        if ($id) {
            return (int) $id;
        }

        $stmt = $this->pdo->prepare("INSERT INTO niveles_formacion (nombre_nivel) VALUES (:nombre)");
        $stmt->execute([':nombre' => $nombre]);

        return (int) $this->pdo->lastInsertId();
    }

    // Igual que el nivel, pero con el ambiente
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
